#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Builds cms/install/seed.json (initial content for the PHP site) from tools/content.py,
with the client's change requests of 01.12.2026 applied:
  1. contact form posts to the server (info@bionut.az)   2. home intro photo
  3. products page photo   4. quality-control step photo   5. blanched kernels photo
  6. raw kernel specification   7. in-shell photo   8. official company name   9. About text

    python3 tools/cms_seed.py
"""
import glob
import json
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.insert(0, os.path.join(ROOT, "tools"))
import content as C  # noqa: E402

OUT = os.path.join(ROOT, "cms", "install", "seed.json")
NOW = "2026-12-02 12:00:00"
LANGS = ["az", "en", "ru"]

OLD_NAMES = {
    "“Gilan Qəbələ Qida Məhsullarının İstehsalı” ASC": "“Gilan Qəbələ Yeyinti Məhsulları İstehsalı” ASC",
    "Gilan Gabala Food Products Manufacturing OJSC": "Gilan Gabala Manufacture of Food Stuffs OJSC",
    "sentyabrın ortası – oktyabr aylarında": "sentyabrın ortasından oktyabrın sonunadək",
}


def clean(s):
    """Sentri rule: no long dashes and no spaced hyphen anywhere in the copy."""
    if not isinstance(s, str):
        return s
    for a, b in OLD_NAMES.items():
        s = s.replace(a, b)
    s = re.sub(r"(\d)\s*[–—]\s*(\d)", r"\1-\2", s)          # ranges 9–11, 09:00 – 18:00
    s = re.sub(r"(\w)\s+[–—]\s+(\w)", r"\1, \2", s)          # "word – word" -> "word, word"
    s = s.replace(" – ", ", ").replace(" — ", ", ").replace("–", "-").replace("—", "-")
    s = s.replace(",,", ",").replace(", ,", ",")
    return s


def tr(d, key, out):
    for l in LANGS:
        out["%s_%s" % (key, l)] = clean(d[l])
    return out


def T(az, en, ru):
    return {"az": az, "en": en, "ru": ru}


def img(name):
    return "assets/img/%s.webp" % name


def base(i):
    return {"sort": (i + 1) * 10, "status": 1, "created_at": NOW, "updated_at": NOW}


tables = {}

# ---------------------------------------------------------------- slides / stats / marquee
tables["slides"] = [tr(lbl, "label", tr(cap, "caption", {"image": img(im), **base(i)})) for i, (im, lbl, cap) in enumerate(C.HOME["slides"])]
tables["stats"] = [tr(lbl, "label", {"number": n, "suffix": s, **base(i)}) for i, (n, s, lbl) in enumerate(C.HOME["stats"])]
tables["marquee"] = [tr(m, "text", base(i)) for i, m in enumerate(C.HOME["marquee"])]

# ---------------------------------------------------------------- products
RAW_SPEC_INFO = "Product: Raw Hazelnut Kernel\nVariety: Ata-Baba\nYear: 2026-2027\nCaliber: 11-13"
RAW_SPEC = """# Physical properties
External view | Conforms to norms | Kernel, whole, of normal development, light brown shell | EU Regulation No 1284/2002
Taste and odor | Conforms to norms. Hazelnuts with a brown or dark brown heart and slightly separated cotyledons, without affecting odour or taste, are not considered defective. | Characteristic hazelnut kernels, without foreign odor and taste | TS 3075
Density | Solid | Solid | TS 3075
Over size | Max 5% | 5% | TS 3075
Under size | Max 5% | 5% | TS 3075
Rotten / rancid / bitter | Max 2% | 2% | TS 3075
Broken | Max 2% | 2% | TS 3075
Foreign materials | 0.05% | 0.05% | TS 3075
Moisture | Max 6% | 6% | TS 3075
Mechanical damages | Max 3% | 8% | TS 3075
Fat | 55-65% | 55-65% | TS 3075
Chimichato | 4 µg/kg | 4 µg/kg | EU 915/2023
Twins | 2% | 3% | TS 3075
Shrivelled | 1% | 2% | TS 3075
Oblong | 0.5% | 0.5% | TS 3075
Yellow hazelnuts | 1% | 2% | TS 3075
Shell | 0.25% | 0.25% | TS 3075
# Chemical properties
Presence of live pests | Not detected | Not permitted | EC 852/2004, EC 178/2002
Mass concentration of free acids (as oleic acid), % | 0.5 | 0.8 | EC 852/2004, EC 178/2002
Lead | 0.1 ppm | 0.1 ppm | EU 2023/915
Cadmium | Not detected | 0.05 mg/kg | EU 2023/915
Hexachlorocyclohexane | Not detected | < 0.1 mg/kg | EU 396/2005
DDT and its metabolites (DDT+DDE+DDD) | Not detected | < 0.05 mg/kg | EU 396/2005
# Aflatoxin, ppb
Aflatoxin B1 | < 1 ppb | < 8.0 µg/kg | EU 2023/915
Aflatoxin total | < 1 ppb | < 15.0 µg/kg | EU 2023/915
# Microbiological data
Mould, CFU/g, not more | 1.1×10² | 1.0×10³ | EC 2073/2005
Pathogenic incl. Salmonella in 25 g product | Not detected | Not permitted | EC 2073/2005
"BFCP" coliforms in 0.01 g product | Not detected | Not permitted | EC 2073/2005"""

IMAGE_OVERRIDE = {
    "blanched-hazelnut-kernels": ("p-blanched-bowl", ["g-blanched-vacuum"]),   # change 5
    "in-shell-hazelnuts": ("p-inshell-real", ["orchard-branch", "hazel-branch", "orchard-tree"]),  # change 7
}

prods = []
for i, p in enumerate(C.PRODUCTS):
    main, gal = IMAGE_OVERRIDE.get(p["slug"], (p["img"], p["gallery"]))
    row = {
        "slug": p["slug"], "image": img(main), "gallery": "\n".join(img(g) for g in gal),
        "moisture": clean(p["moisture"] or ""), "size_kind": p["size_kind"],
        "sizes": clean(", ".join(p["sizes"])) if p["sizes"] else "",
        "spec_info": "", "spec": "", "spec_pdf": "",
        **base(i),
    }
    tr(p["name"], "name", row)
    tr(p["short"], "short", row)
    tr(p["long"], "long", row)
    if p["packaging"]:
        tr(p["packaging"], "packaging", row)
    else:
        for l in LANGS:
            row["packaging_" + l] = ""
    for l in LANGS:
        row["apps_" + l] = "\n".join(clean(a[l]) for a in p["apps"])
        row["meta_title_" + l] = ""
        row["meta_desc_" + l] = ""
    if p["slug"] == "natural-hazelnut-kernels":   # change 6
        row["spec_info"] = RAW_SPEC_INFO
        row["spec"] = RAW_SPEC
    prods.append(row)
tables["products"] = prods

# ---------------------------------------------------------------- process
step_img = {"step-quality": "step-quality-control"}   # change 4
tables["steps"] = [tr(s["t"], "title", tr(s["s"], "subtitle", tr(s["p"], "text", {"image": img(step_img.get(s["img"], s["img"])), **base(i)})))
                   for i, s in enumerate(C.STEPS)]
tables["quality"] = [tr(t_, "title", tr(d, "text", {"icon": k, **base(i)})) for i, (k, t_, d) in enumerate(C.QUALITY)]
certs = []
for i, c in enumerate(C.CERTS):
    row = {"code": c["code"], "logo": "assets/brand/certs/%s.webp" % c["logo"], "number": c["number"] or "",
           "issuer": c["issuer"] or "", "valid": c["valid"] or "", "pdf": ("assets/certificates/" + c["pdf"]) if c["pdf"] else "", **base(i)}
    tr(c["name"], "name", row)
    tr(c["desc"], "desc", row)
    certs.append(row)
tables["certificates"] = certs

# ---------------------------------------------------------------- company
tables["facts"] = [tr(t_, "label", {"number": n, **base(i)}) for i, (n, t_) in enumerate(C.ABOUT["facts"])]

VALUES = [  # change 9
    (T("Keyfiyyət və qida təhlükəsizliyi", "Quality & Food Safety", "Качество и безопасность пищевой продукции"),
     T("Becərmə, emal və çatdırılmanın hər mərhələsində yüksək standartların qorunması.",
       "Maintaining high standards throughout every stage of cultivation, processing and delivery.",
       "Соблюдение высоких стандартов на каждом этапе выращивания, переработки и поставки.")),
    (T("Davamlılıq", "Sustainability", "Устойчивость"),
     T("Kənd təsərrüfatı və istehsal resurslarının məsuliyyətlə idarə olunması.",
       "Managing agricultural and production resources responsibly.",
       "Ответственное управление сельскохозяйственными и производственными ресурсами.")),
    (T("Etibarlılıq", "Reliability", "Надёжность"),
     T("Sabitlik, şəffaflıq və etibarlı tədarük vasitəsilə uzunmüddətli münasibətlərin qurulması.",
       "Building lasting relationships through consistency, transparency and dependable supply.",
       "Долгосрочные отношения на основе стабильности, прозрачности и надёжных поставок.")),
    (T("İnnovasiya", "Innovation", "Инновации"),
     T("Kənd təsərrüfatı təcrübələrimizin, emal texnologiyalarımızın və əməliyyat səmərəliliyimizin davamlı təkmilləşdirilməsi.",
       "Continuously improving our agricultural practices, processing technologies and operational efficiency.",
       "Постоянное совершенствование агротехники, технологий переработки и операционной эффективности.")),
    (T("Dürüstlük", "Integrity", "Честность"),
     T("Biznesin məsuliyyət, peşəkarlıq və tərəfdaşlarımıza hörmətlə aparılması.",
       "Conducting business with responsibility, professionalism and respect for our partners.",
       "Ведение бизнеса ответственно, профессионально и с уважением к нашим партнёрам.")),
]
tables["company_values"] = [tr(t_, "title", tr(d, "text", base(i))) for i, (t_, d) in enumerate(VALUES)]

team = []
for i, m in enumerate(C.ABOUT["team"]):
    role = m["role"]
    if m["email"].startswith("rahib"):   # title from his email signature
        role = T("İstehsalat rəisi", "Head of Production", "Начальник производства")
    row = {"email": m["email"], "phone": "", "photo": "", **base(i)}
    tr(m["name"], "name", row)
    tr(role, "role", row)
    team.append(row)
tables["team"] = team

tables["markets"] = [tr(n, "name", {"code": code, "country": str(int(mid)), **base(i)}) for i, (code, mid, n) in enumerate(C.MARKETS)]

# ---------------------------------------------------------------- articles
arts = []
for i, a in enumerate(C.ARTICLES):
    row = {"slug": a["slug"], "image": img(a["img"]), "read_min": a["read"], "published_at": a["date"] + " 10:00:00",
           "sources": "\n".join("%s | %s" % (clean(t_), u) for t_, u in a["sources"]), **base(i)}
    del row["sort"]
    tr(a["title"], "title", row)
    tr(a["tag"], "tag", row)
    tr(a["excerpt"], "excerpt", row)
    tr(a["body"], "body", row)
    for l in LANGS:
        row["meta_title_" + l] = ""
        row["meta_desc_" + l] = ""
    arts.append(row)
tables["articles"] = arts

# ---------------------------------------------------------------- menu
links = {"home": "@home", "about": "@about", "products": "@products", "process": "@process", "certifications": "@certifications", "contact": "@contact"}
tables["menu_items"] = [tr(lbl, "label", {"link": links[k], "new_tab": 0, **base(i)}) for i, (k, lbl) in enumerate(C.NAV)]

# ---------------------------------------------------------------- media library (existing images, so admins can pick them)
media = []
for f in sorted(glob.glob(os.path.join(ROOT, "cms", "assets", "img", "*.webp")) + glob.glob(os.path.join(ROOT, "cms", "assets", "brand", "certs", "*.webp"))):
    rel = os.path.relpath(f, os.path.join(ROOT, "cms"))
    media.append({"path": rel, "name": os.path.basename(f), "mime": "image/webp", "size": os.path.getsize(f), "created_at": NOW})
for f in sorted(glob.glob(os.path.join(ROOT, "cms", "assets", "certificates", "*.pdf"))):
    rel = os.path.relpath(f, os.path.join(ROOT, "cms"))
    media.append({"path": rel, "name": os.path.basename(f), "mime": "application/pdf", "size": os.path.getsize(f), "created_at": NOW})
tables["media"] = media

# ---------------------------------------------------------------- settings
S = {}


def st(key, d):
    if isinstance(d, dict):
        tr(d, key, S)
    else:
        S[key] = clean(d)


H, A, P, PR, CP, K, IP, U = C.HOME, C.ABOUT, C.PRODUCTS_PAGE, C.PROCESS_PAGE, C.CERT_PAGE, C.CONTACT, C.INSIGHTS_PAGE, C.UI

LEGAL = T("“Gilan Qəbələ Yeyinti Məhsulları İstehsalı” ASC", "Gilan Gabala Manufacture of Food Stuffs OJSC",
          "ОАО «Гилан Габала по производству пищевых продуктов»")   # change 8
st("legal_name", LEGAL)
st("tagline", U["tagline"])
st("footer_tag", U["footer_tag"])
st("copyright", C.COMPANY["copyright"])
st("logo", "assets/brand/bionut-logo.png")
st("favicon", "assets/brand/bionut-logo.png")
st("phones", "\n".join(C.COMPANY["phones"]))
st("emails", "\n".join(C.COMPANY["emails"]))
st("address", C.COMPANY["address"])
st("hours", T("Bazar ertəsi-Cümə, 09:00-18:00 (GMT+4)", "Monday to Friday, 09:00-18:00 (GMT+4)", "Понедельник-пятница, 09:00-18:00 (GMT+4)"))
st("map_query", C.COMPANY["map_query"])
st("contact_recipient", "info@bionut.az")   # change 1
st("mail_from", "info@bionut.az")
st("smtp_secure", "ssl")
for k in ("home_eyebrow:eyebrow", "home_h1:h1", "home_lead:lead", "home_cta1:cta1", "home_cta2:cta2",
          "intro_eyebrow", "intro_h", "intro_p", "intro_link", "products_eyebrow", "products_h", "products_p",
          "process_eyebrow", "process_h", "process_link", "quality_h", "cert_eyebrow", "cert_h", "cert_link",
          "markets_eyebrow", "markets_h", "markets_p", "markets_origin", "insights_eyebrow", "insights_h", "cta_h", "cta_p"):
    dst, _, src = k.partition(":")
    st(dst, H[src or dst])
for l in LANGS:
    S["intro_points_" + l] = "\n".join(clean(x[l]) for x in H["intro_points"])
st("intro_image", img("orchard-alley"))   # change 2
st("intro_image2", img("catkins"))
st("cta_image", img("forklift-pallet"))
for k in ("stats", "marquee", "intro", "products", "process", "quality", "certs", "markets", "insights"):
    S["show_" + k] = "1"

# About (change 9)
STORY = {
    "en": [
        "Gilan Gabala Manufacture of Food Stuffs OJSC has been operating since 2005, building over two decades of experience in hazelnut processing and export. Today, the company is recognized as one of Azerbaijan's leading hazelnut producers and exporters, supplying high-quality products to international markets.",
        "Our processing facility has an annual production capacity of over 7,000 tons of hazelnuts per season and a daily processing capacity exceeding 20 tons. Our production operations are designed to meet international food safety and quality requirements and are managed in accordance with the FSSC 22000 Food Safety Management System.",
        "We own and manage 500 hectares of hazelnut orchards, where cultivation and orchard management are overseen by specialists with more than 20 years of professional experience. Our agricultural practices focus on responsible resource management, sustainable cultivation and maintaining the quality of our raw materials.",
        "We produce and export both organic and conventional hazelnuts, ensuring traceability throughout the supply chain, from orchard to finished product.",
        "Our products reach international markets, including Germany, Italy, Turkey and Canada, where we strive to build lasting partnerships through consistent quality, food safety, dependable supply and customer-focused service.",
    ],
    "az": [
        "2005-ci ildən fəaliyyət göstərən “Gilan Qəbələ Yeyinti Məhsulları İstehsalı” ASC fındığın emalı və ixracı sahəsində iyirmi ildən artıq təcrübə toplayıb. Bu gün şirkət Azərbaycanın aparıcı fındıq istehsalçıları və ixracatçılarından biri kimi tanınır və beynəlxalq bazarlara yüksək keyfiyyətli məhsullar tədarük edir.",
        "Emal müəssisəmizin illik istehsal gücü mövsüm ərzində 7 000 tondan, gündəlik emal gücü isə 20 tondan çoxdur. İstehsal proseslərimiz beynəlxalq qida təhlükəsizliyi və keyfiyyət tələblərinə cavab verəcək şəkildə qurulub və FSSC 22000 Qida Təhlükəsizliyi İdarəetmə Sisteminə uyğun idarə olunur.",
        "500 hektar fındıq bağı şirkətimizə məxsusdur və bizim tərəfimizdən idarə olunur. Bağlarda becərmə və bağ idarəçiliyinə 20 ildən artıq peşəkar təcrübəyə malik mütəxəssislər nəzarət edir. Kənd təsərrüfatı təcrübələrimiz resurslardan məsuliyyətlə istifadəyə, davamlı becərməyə və xammalın keyfiyyətinin qorunmasına yönəlib.",
        "Biz həm üzvi, həm də ənənəvi fındıq istehsal və ixrac edir, bağdan hazır məhsula qədər bütün tədarük zənciri boyunca izlənilməni təmin edirik.",
        "Məhsullarımız Almaniya, İtaliya, Türkiyə və Kanada da daxil olmaqla beynəlxalq bazarlara çatdırılır. Bu bazarlarda sabit keyfiyyət, qida təhlükəsizliyi, etibarlı tədarük və müştəri yönümlü xidmət vasitəsilə uzunmüddətli tərəfdaşlıqlar qurmağa çalışırıq.",
    ],
    "ru": [
        "ОАО «Гилан Габала по производству пищевых продуктов» работает с 2005 года и накопило более двадцати лет опыта в переработке и экспорте фундука. Сегодня компания признана одним из ведущих производителей и экспортёров фундука в Азербайджане и поставляет высококачественную продукцию на международные рынки.",
        "Годовая производственная мощность нашего предприятия превышает 7 000 тонн фундука за сезон, а суточная мощность переработки составляет более 20 тонн. Производственные процессы выстроены в соответствии с международными требованиями к безопасности и качеству пищевой продукции и управляются по системе менеджмента безопасности пищевой продукции FSSC 22000.",
        "Нам принадлежат 500 гектаров фундуковых садов, которыми мы управляем самостоятельно; выращивание и уход за садами контролируют специалисты с более чем 20-летним профессиональным опытом. Наши агротехнические практики направлены на ответственное использование ресурсов, устойчивое выращивание и сохранение качества сырья.",
        "Мы производим и экспортируем как органический, так и традиционный фундук, обеспечивая прослеживаемость по всей цепочке поставок, от сада до готовой продукции.",
        "Наша продукция поставляется на международные рынки, в том числе в Германию, Италию, Турцию и Канаду, где мы стремимся выстраивать долгосрочное партнёрство благодаря стабильному качеству, безопасности продукции, надёжным поставкам и клиентоориентированному сервису.",
    ],
}
st("about_title", A["title"])
st("about_eyebrow", A["eyebrow"])
st("about_h1", A["h1"])
st("about_lead", A["lead"])
st("about_banner", img("orchard-rows"))
st("about_story_h", A["story_h"])
for l in LANGS:
    S["about_story_" + l] = "".join("<p>%s</p>" % clean(x) for x in STORY[l])
st("about_mission_h", T("Missiyamız", "Our Mission", "Наша миссия"))
st("about_mission", T("Məsuliyyətli kənd təsərrüfatı təcrübələri, müasir emal texnologiyaları və güzəştsiz qida təhlükəsizliyi standartları ilə qlobal bazarlara yüksək keyfiyyətli fındıq məhsulları çatdırmaq.",
                      "To deliver high-quality hazelnut products to global markets through responsible agricultural practices, modern processing technologies and uncompromising food safety standards.",
                      "Поставлять высококачественную продукцию из фундука на мировые рынки, опираясь на ответственные агротехнические практики, современные технологии переработки и бескомпромиссные стандарты безопасности пищевой продукции."))
st("about_vision_h", T("Vizyonumuz", "Our Vision", "Наше видение"))
st("about_vision", T("Keyfiyyət, davamlılıq, innovasiya və uzunmüddətli tərəfdaşlıqla tanınan etibarlı beynəlxalq fındıq istehsalçısı və ixracatçısı kimi mövqeyimizi möhkəmləndirmək.",
                     "To strengthen our position as a trusted international hazelnut producer and exporter, recognized for quality, sustainability, innovation and long-term partnerships.",
                     "Укреплять позиции надёжного международного производителя и экспортёра фундука, признанного за качество, устойчивость, инновации и долгосрочное партнёрство."))
st("about_values_h", T("Dəyərlərimiz", "Our Values", "Наши ценности"))
st("about_team_eyebrow", A["team_eyebrow"])
st("about_team_h", A["team_h"])
st("about_gallery", "\n".join(img(x) for x in ("orchard-young", "orchard-tree", "orchard-branch")))
st("about_meta", A["meta"])

# Products page (change 3)
st("products_title", P["title"])
st("products_page_eyebrow", P["eyebrow"])
st("products_page_h1", P["h1"])
st("products_page_lead", P["lead"])
st("custom_h", P["custom_h"])
st("custom_p", P["custom_p"])
st("custom_image", img("big-bags-hall"))
st("custom_image2", img("g-mixed"))
st("moq_title", U["moq_title"])
st("moq", U["moq"])
st("origin_val", U["origin_val"])
st("spec_note", T("Göstəricilər hər partiya üçün Analiz Sertifikatı (CoA) ilə təsdiqlənir. Fərdi tələblər müqavilə əsasında razılaşdırılır. Qiymətlər sorğu əsasında.",
                  "Parameters are confirmed for each lot by a Certificate of Analysis (CoA). Individual requirements are agreed per contract. Prices on request.",
                  "Показатели подтверждаются для каждой партии сертификатом анализа (CoA). Индивидуальные требования согласовываются в контракте. Цены по запросу."))
st("products_meta", P["meta"])

# Process page
st("process_title", PR["title"])
st("process_page_eyebrow", PR["eyebrow"])
st("process_page_h1", PR["h1"])
st("process_page_lead", PR["lead"])
st("process_banner", img("hero-orchard"))
st("stages_h", PR["stages_h"])
st("quality_eyebrow", PR["quality_eyebrow"])
st("quality_page_h", PR["quality_h"])
st("quality_p", PR["quality_p"])
st("process_gallery", "\n".join(img(x) for x in ("processing-hall", "forklift-loading", "truck-bigbags")))
st("process_cta_image", img("warehouse-hall"))
st("process_meta", PR["meta"])

# Certifications / contact / insights
st("certs_title", CP["title"])
st("certs_page_eyebrow", CP["eyebrow"])
st("certs_page_h1", CP["h1"])
st("certs_page_lead", CP["lead"])
st("certs_meta", CP["meta"])
st("contact_title", K["title"])
st("contact_page_eyebrow", K["eyebrow"])
st("contact_page_h1", K["h1"])
st("contact_page_lead", K["lead"])
st("form_h", K["form_h"])
st("contact_meta", K["meta"])
st("insights_title", IP["title"])
st("insights_page_eyebrow", IP["eyebrow"])
st("insights_page_h1", IP["h1"])
st("insights_page_lead", IP["lead"])
st("insights_meta", IP["meta"])

# SEO
st("meta_title", H["title"])
st("meta_desc", H["meta"])
st("og_image", "assets/img/og-image.jpg")

seed = {"tables": tables, "settings": S}

# Guard: no long dashes or spaced hyphens anywhere in the copy
bad = []
for t_, rows in tables.items():
    for r in rows:
        for k, v in r.items():
            if isinstance(v, str) and k not in ("d",) and (re.search(r"[–—]", v) or re.search(r"\s-\s", re.sub(r"<[^>]+>", "", v))):
                bad.append((t_, k, v[:90]))
for k, v in S.items():
    if isinstance(v, str) and (re.search(r"[–—]", v) or re.search(r"\s-\s", v)):
        bad.append(("settings", k, v[:90]))
for b in bad:
    print("DASH:", b)

os.makedirs(os.path.dirname(OUT), exist_ok=True)
with open(OUT, "w", encoding="utf-8") as f:
    json.dump(seed, f, ensure_ascii=False, indent=1)
print("seed.json: %s" % ", ".join("%s=%d" % (k, len(v)) for k, v in tables.items()), "| settings=%d" % len(S))
