/* BIONUT: site behaviour (no dependencies) */
(function () {
  "use strict";
  var doc = document.documentElement;
  doc.classList.add("js");
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Sticky header state (only colours change, header height stays fixed so the page never jumps) */
  var header = document.querySelector(".site-header");
  var ticking = false;
  function onScroll() {
    if (ticking || !header) return;
    ticking = true;
    requestAnimationFrame(function () {
      var y = window.scrollY, on = header.classList.contains("scrolled");
      if (!on && y > 24) header.classList.add("scrolled");
      else if (on && y < 4) header.classList.remove("scrolled");
      ticking = false;
    });
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* Print buttons (policy pages) */
  document.querySelectorAll(".js-print").forEach(function (b) { b.addEventListener("click", function () { window.print(); }); });

  /* Mobile menu */
  var toggle = document.querySelector(".menu-toggle");
  if (toggle) {
    toggle.addEventListener("click", function () {
      var open = document.body.classList.toggle("menu-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && document.body.classList.contains("menu-open")) {
        document.body.classList.remove("menu-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.focus();
      }
    });
    window.addEventListener("resize", function () {
      if (window.innerWidth > 1120) { document.body.classList.remove("menu-open"); toggle.setAttribute("aria-expanded", "false"); }
    });
  }

  /* Hero slideshow */
  var hero = document.querySelector(".hero-full");
  if (hero) {
    var slides = hero.querySelectorAll(".hero-slide");
    var dots = hero.querySelectorAll(".hero-dot");
    var cap = hero.querySelector(".hero-cap");
    var SLIDE_MS = 6500, cur = 0, timer = null;
    hero.style.setProperty("--slide-ms", SLIDE_MS + "ms");
    function go(n) {
      if (n === cur) return;
      slides[cur].classList.remove("is-active");
      dots[cur].classList.remove("is-active");
      dots[cur].setAttribute("aria-selected", "false");
      cur = (n + slides.length) % slides.length;
      var img = slides[cur].querySelector("img");
      if (img && img.loading === "lazy") img.loading = "eager";
      // restart the zoom + progress animations
      void slides[cur].offsetWidth;
      slides[cur].classList.add("is-active");
      dots[cur].classList.add("is-active");
      dots[cur].setAttribute("aria-selected", "true");
      if (cap) {
        cap.style.opacity = "0";
        setTimeout(function () { cap.textContent = slides[cur].getAttribute("data-cap"); cap.style.opacity = "1"; }, 350);
      }
      var nxt = slides[(cur + 1) % slides.length].querySelector("img");
      if (nxt && nxt.loading === "lazy") nxt.loading = "eager";
    }
    function start() { stop(); if (!reduce) timer = setInterval(function () { go(cur + 1); }, SLIDE_MS); }
    function stop() { if (timer) clearInterval(timer); timer = null; }
    dots.forEach(function (d, i) { d.addEventListener("click", function () { go(i); start(); }); });
    document.addEventListener("visibilitychange", function () { if (document.hidden) stop(); else start(); });
    if (reduce) hero.classList.add("paused");
    start();
  }

  /* Reveal on scroll + count-up */
  function countUp(el) {
    var target = parseFloat(el.getAttribute("data-count").replace(/,/g, ""));
    var hasComma = el.getAttribute("data-count").indexOf(",") > -1;
    var fmt = function (n) { var s = Math.round(n).toString(); return hasComma ? s.replace(/\B(?=(\d{3})+(?!\d))/g, ",") : s; };
    if (reduce) { el.firstChild.nodeValue = fmt(target); return; }
    var start = null, dur = 1400;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.firstChild.nodeValue = fmt(target * eased);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var targets = document.querySelectorAll(".reveal, [data-count]");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var t = en.target;
        if (t.hasAttribute("data-count")) countUp(t); else t.classList.add("in");
        io.unobserve(t);
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    targets.forEach(function (t) {
      if (t.hasAttribute("data-count")) t.firstChild.nodeValue = "0";
      io.observe(t);
    });
  } else {
    targets.forEach(function (t) { t.classList.add("in"); });
  }

  /* World map interactions */
  var map = document.querySelector(".world-map");
  if (map) {
    var tip = document.querySelector(".map-tip");
    var wrap = map.closest(".map-wrap");
    var buttons = document.querySelectorAll(".market-list button");
    function setActive(code, show) {
      map.querySelectorAll(".active").forEach(function (n) { n.classList.remove("active"); });
      buttons.forEach(function (b) { b.classList.toggle("active", b.dataset.code === code); });
      if (!code) { if (tip) tip.classList.remove("show"); return; }
      map.querySelectorAll('[data-code="' + code + '"]').forEach(function (n) { n.classList.add("active"); });
      if (tip && show) {
        var pin = map.querySelector('.pin[data-code="' + code + '"]');
        if (pin) {
          var vb = map.viewBox.baseVal, r = map.getBoundingClientRect();
          var x = (pin.cx.baseVal.value - vb.x) / vb.width * r.width;
          var y = (pin.cy.baseVal.value - vb.y) / vb.height * r.height;
          tip.textContent = pin.getAttribute("data-name");
          tip.style.left = x + "px"; tip.style.top = y + "px";
          tip.classList.add("show");
        }
      }
    }
    map.querySelectorAll("[data-code]").forEach(function (n) {
      n.addEventListener("mouseenter", function () { setActive(n.dataset.code, true); });
      n.addEventListener("mouseleave", function () { setActive(null); });
    });
    buttons.forEach(function (b) {
      b.addEventListener("mouseenter", function () { setActive(b.dataset.code, true); });
      b.addEventListener("focus", function () { setActive(b.dataset.code, true); });
      b.addEventListener("mouseleave", function () { setActive(null); });
      b.addEventListener("blur", function () { setActive(null); });
      b.addEventListener("click", function () { setActive(b.dataset.code, true); });
    });
    if (wrap && !reduce) {
      var routes = map.querySelectorAll(".route");
      routes.forEach(function (p) {
        var len = p.getTotalLength();
        p.style.strokeDasharray = len; p.style.strokeDashoffset = len;
      });
      var mio = new IntersectionObserver(function (en) {
        if (!en[0].isIntersecting) return;
        routes.forEach(function (p, i) {
          p.style.transition = "stroke-dashoffset 1.6s cubic-bezier(.2,.7,.2,1) " + (i * 0.12) + "s";
          p.style.strokeDashoffset = "0";
          p.addEventListener("transitionend", function () { p.style.strokeDasharray = ""; p.style.strokeDashoffset = ""; p.style.transition = ""; }, { once: true });
        });
        mio.disconnect();
      }, { threshold: 0.3 });
      mio.observe(wrap);
    }
  }

  /* Product gallery */
  var main = document.querySelector(".pd-main");
  if (main) {
    var mainPic = main.querySelector("picture");
    document.querySelectorAll(".pd-thumbs button").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var src = btn.querySelector("picture").cloneNode(true);
        var img = src.querySelector("img");
        img.alt = btn.getAttribute("data-alt") || img.alt;
        img.removeAttribute("loading");
        mainPic.replaceWith(src); mainPic = src;
        document.querySelectorAll(".pd-thumbs button").forEach(function (b) { b.setAttribute("aria-pressed", b === btn ? "true" : "false"); });
      });
    });
  }

  /* Enquiry form: validated in the browser, sent to the server (stored in the admin panel and emailed to sales) */
  document.querySelectorAll("#enquiry, form.enquiry").forEach(function (form) {
    var out = form.querySelector(".form-msg");
    var btn = form.querySelector("button[type=submit]");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = true;
      form.querySelectorAll("[required]").forEach(function (inp) {
        var valid = inp.value.trim() !== "" && (inp.type !== "email" || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inp.value.trim()));
        inp.closest(".field").classList.toggle("invalid", !valid);
        if (!valid) ok = false;
      });
      out.classList.remove("is-ok", "is-error");
      if (!ok) { out.textContent = form.getAttribute("data-required"); out.classList.add("is-error"); return; }
      var label = btn.innerHTML;
      btn.disabled = true;
      btn.textContent = form.getAttribute("data-sending");
      out.textContent = "";
      fetch(form.action, { method: "POST", body: new FormData(form), headers: { "X-Requested-With": "fetch" }, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          out.textContent = res.message || "";
          out.classList.add(res.ok ? "is-ok" : "is-error");
          if (res.ok) { form.reset(); form.querySelectorAll(".invalid").forEach(function (f) { f.classList.remove("invalid"); }); }
        })
        .catch(function () { form.submit(); })
        .then(function () { btn.disabled = false; btn.innerHTML = label; });
    });
  });
})();
