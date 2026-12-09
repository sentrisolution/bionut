<?php
/**
 * Bütün idarə olunan məzmun növlərinin tərifi.
 * Bu fayl həm verilənlər bazası sxemini (installer), həm də admin paneldəki
 * siyahı/redaktə formalarını avtomatik qurur.
 *
 * Sahə tipləri: text, textarea, html, image, images, file, number, bool, select, slug,
 *               datetime, url, icon, link, lines, code
 * 'i18n' => true olan sahələr hər dil üçün ayrıca sütun yaradır (name_az, name_en, name_ru).
 */
defined('ROOT') || exit;

$countries = [];
$map = json_decode((string)@file_get_contents(__DIR__ . '/map.json'), true);
foreach (($map['countries'] ?? []) as $cid => $c) {
    if (!empty($c['d'])) $countries[$cid] = $c['name'];
}
asort($countries);

$status = ['name' => 'status', 'label' => 'Saytda göstər', 'type' => 'bool', 'default' => 1];
$sort = ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'];

return [
    /* ---------------- Ana səhifə ---------------- */
    'slides' => [
        'label' => 'Ana səhifə slayderi', 'icon' => 'image', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'label', 'caption', 'sort', 'status'],
        'fields' => [
            ['name' => 'label', 'label' => 'Qısa ad (slayder düyməsində, məs. "Mənşə")', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'caption', 'label' => 'Şəkil altı yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'image', 'label' => 'Şəkil (geniş, ən azı 1800px)', 'type' => 'image', 'required' => true],
            $sort, $status,
        ],
    ],
    'stats' => [
        'label' => 'Rəqəmlər', 'icon' => 'chart', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['number', 'label', 'sort', 'status'],
        'fields' => [
            ['name' => 'number', 'label' => 'Rəqəm (məs. 7,000)', 'type' => 'text', 'required' => true],
            ['name' => 'suffix', 'label' => 'Rəqəmdən sonra (məs. "+")', 'type' => 'text'],
            ['name' => 'label', 'label' => 'Yazı', 'type' => 'text', 'i18n' => true, 'required' => true],
            $sort, $status,
        ],
    ],
    'marquee' => [
        'label' => 'Nişanlar zolağı', 'icon' => 'layers', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['text', 'sort', 'status'],
        'fields' => [
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'text', 'i18n' => true, 'required' => true],
            $sort, $status,
        ],
    ],

    /* ---------------- Məhsullar ---------------- */
    'products' => [
        'label' => 'Məhsullar', 'icon' => 'box', 'group' => 'catalog',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'name', 'moisture', 'sort', 'status'],
        'search' => ['name_az', 'name_en', 'name_ru'],
        'fields' => [
            ['name' => 'name', 'label' => 'Məhsulun adı', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'from' => 'name', 'hint' => 'Bütün dillərdə eyni ünvan istifadə olunur. Dəyişsəniz köhnə link işləməyəcək.'],
            ['name' => 'short', 'label' => 'Qısa təsvir (kartda)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'long', 'label' => 'Ətraflı təsvir (məhsul səhifəsində)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'image', 'label' => 'Əsas şəkil (kvadrat, ən azı 1000px)', 'type' => 'image', 'required' => true],
            ['name' => 'gallery', 'label' => 'Əlavə şəkillər', 'type' => 'images'],
            ['name' => 'moisture', 'label' => 'Nəmlik (məs. Max. 6%). Boş: "Sorğu əsasında"', 'type' => 'text'],
            ['name' => 'size_kind', 'label' => 'Ölçü növü', 'type' => 'select', 'options' => ['calibers' => 'Kalibrlər', 'sizes' => 'Hissəcik ölçüləri']],
            ['name' => 'sizes', 'label' => 'Kalibrlər / ölçülər (vergüllə, məs. 9-11 mm, 11-13 mm)', 'type' => 'text'],
            ['name' => 'packaging', 'label' => 'Qablaşdırma. Boş: "Sorğu əsasında"', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'apps', 'label' => 'İstifadə sahələri (hər sətir bir sahə)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'spec_info', 'label' => 'Spesifikasiya: başlıq məlumatları (hər sətir "Açar: dəyər", məs. Variety: Ata-Baba)', 'type' => 'lines'],
            ['name' => 'spec', 'label' => 'Spesifikasiya cədvəli', 'type' => 'lines',
             'hint' => 'Hər sətir bir göstərici: Göstərici | Faktiki nəticə | Norma | Metod. Bölmə başlığı üçün sətrin əvvəlinə # yazın (məs. # Physical properties). Boş qalsa, qısa cədvəl göstərilir.'],
            ['name' => 'spec_pdf', 'label' => 'Hazır spesifikasiya faylı (PDF, istəyə bağlı)', 'type' => 'file',
             'hint' => 'Fayl yükləsəniz, "Spesifikasiyanı yüklə" düyməsi bu faylı açır. Yükləməsəniz, yuxarıdakı cədvəldən Bionut blankında çap üçün səhifə yaradılır.'],
            ['name' => 'meta_title', 'label' => 'SEO başlıq', 'type' => 'text', 'i18n' => true, 'tab' => 'seo'],
            ['name' => 'meta_desc', 'label' => 'SEO təsvir', 'type' => 'textarea', 'i18n' => true, 'tab' => 'seo'],
            $sort, $status,
        ],
    ],

    /* ---------------- Proses və keyfiyyət ---------------- */
    'steps' => [
        'label' => 'İstehsal mərhələləri', 'icon' => 'layers', 'group' => 'process',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'title', 'subtitle', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'subtitle', 'label' => 'Alt başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'image', 'label' => 'Şəkil (şaquli 4:5)', 'type' => 'image'],
            $sort, $status,
        ],
    ],
    'quality' => [
        'label' => 'Keyfiyyət nəzarətləri', 'icon' => 'shield', 'group' => 'process',
        'order' => 'sort ASC, id ASC',
        'list' => ['icon', 'title', 'sort', 'status'],
        'fields' => [
            ['name' => 'icon', 'label' => 'İkon', 'type' => 'select', 'options' => [
                'lab' => 'Laboratoriya', 'metal' => 'Metal detektor', 'raw' => 'Xammal yoxlaması', 'monitor' => 'Monitorinq',
                'finished' => 'Hazır məhsul', 'trace' => 'İzlənilmə']],
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            $sort, $status,
        ],
    ],
    'certificates' => [
        'label' => 'Sertifikatlar', 'icon' => 'award', 'group' => 'process',
        'order' => 'sort ASC, id ASC',
        'list' => ['logo', 'code', 'valid', 'sort', 'status'],
        'fields' => [
            ['name' => 'code', 'label' => 'Kod (məs. FSSC 22000)', 'type' => 'text', 'required' => true],
            ['name' => 'name', 'label' => 'Ad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'desc', 'label' => 'Təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'logo', 'label' => 'Loqo', 'type' => 'image'],
            ['name' => 'number', 'label' => 'Sertifikat nömrəsi', 'type' => 'text'],
            ['name' => 'issuer', 'label' => 'Verən qurum', 'type' => 'text'],
            ['name' => 'valid', 'label' => 'Qüvvədədir (tarix)', 'type' => 'text'],
            ['name' => 'pdf', 'label' => 'Sertifikat faylı (PDF)', 'type' => 'file', 'hint' => 'Fayl yoxdursa, saytda "Nüsxəsini istə" düyməsi göstərilir.'],
            $sort, $status,
        ],
    ],

    /* ---------------- Şirkət ---------------- */
    'facts' => [
        'label' => 'Haqqımızda: faktlar', 'icon' => 'chart', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['number', 'label', 'sort', 'status'],
        'fields' => [
            ['name' => 'number', 'label' => 'Rəqəm (məs. 500+)', 'type' => 'text', 'required' => true],
            ['name' => 'label', 'label' => 'Yazı', 'type' => 'text', 'i18n' => true, 'required' => true],
            $sort, $status,
        ],
    ],
    'company_values' => [
        'label' => 'Dəyərlərimiz', 'icon' => 'heart', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['title', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            $sort, $status,
        ],
    ],
    'team' => [
        'label' => 'Komanda', 'icon' => 'users', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['photo', 'name', 'role', 'email', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad, soyad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'role', 'label' => 'Vəzifə', 'type' => 'text', 'i18n' => true],
            ['name' => 'email', 'label' => 'E-poçt', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'Telefon', 'type' => 'text'],
            ['name' => 'photo', 'label' => 'Foto (boş qalsa, baş hərflər göstərilir)', 'type' => 'image'],
            $sort, $status,
        ],
    ],
    'markets' => [
        'label' => 'İxrac bazarları', 'icon' => 'globe', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['name', 'code', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ölkənin adı', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'code', 'label' => 'Ölkə kodu (2 hərf, məs. DE)', 'type' => 'text', 'required' => true],
            ['name' => 'country', 'label' => 'Xəritədə ölkə', 'type' => 'select', 'options' => ['' => 'Seçin'] + $countries],
            $sort, $status,
        ],
    ],

    /* ---------------- Məqalələr ---------------- */
    'articles' => [
        'label' => 'Bilgi Mərkəzi (məqalələr)', 'icon' => 'pen', 'group' => 'content',
        'order' => 'published_at DESC, id DESC',
        'list' => ['image', 'title', 'published_at', 'status'],
        'search' => ['title_az', 'title_en', 'title_ru'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'from' => 'title'],
            ['name' => 'tag', 'label' => 'Kateqoriya (məs. Bazar icmalı)', 'type' => 'text', 'i18n' => true],
            ['name' => 'excerpt', 'label' => 'Qısa təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'body', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'image', 'label' => 'Əsas şəkil', 'type' => 'image'],
            ['name' => 'sources', 'label' => 'Mənbələr (hər sətir: Ad | https://link)', 'type' => 'lines'],
            ['name' => 'read_min', 'label' => 'Oxu müddəti (dəq). 0: avtomatik', 'type' => 'number'],
            ['name' => 'published_at', 'label' => 'Dərc tarixi', 'type' => 'datetime'],
            ['name' => 'meta_title', 'label' => 'SEO başlıq', 'type' => 'text', 'i18n' => true, 'tab' => 'seo'],
            ['name' => 'meta_desc', 'label' => 'SEO təsvir', 'type' => 'textarea', 'i18n' => true, 'tab' => 'seo'],
            ['name' => 'status', 'label' => 'Dərc olunub', 'type' => 'bool', 'default' => 1],
        ],
    ],

    /* ---------------- Səhifələr ---------------- */
    'pages' => [
        'label' => 'Səhifələr (siyasətlər və s.)', 'icon' => 'file', 'group' => 'content',
        'order' => 'sort ASC, id ASC',
        'list' => ['title', 'slug', 'sort', 'status'],
        'search' => ['title_az', 'title_en', 'title_ru'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'from' => 'title',
             'hint' => 'Səhifə saytın kökündə açılır, məs. bionut.az/food-safety-policy/. Bütün dillərdə eyni ünvan.'],
            ['name' => 'eyebrow', 'label' => 'Başlığın üstündəki kiçik yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'lead', 'label' => 'Giriş mətni (başlığın altında)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'body', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'doc_info', 'label' => 'Sənəd məlumatları (hər sətir "Açar: dəyər", məs. Sənəd №: GQFZ-QTS-001)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'file', 'label' => 'Yüklənəcək fayl (PDF, istəyə bağlı)', 'type' => 'file', 'hint' => 'Fayl yükləsəniz, səhifədə "Sənədi yüklə" düyməsi görünür.'],
            ['name' => 'image', 'label' => 'Paylaşım şəkli (istəyə bağlı)', 'type' => 'image'],
            ['name' => 'in_footer', 'label' => 'Footer-də link göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'on_certs', 'label' => 'Sertifikatlar səhifəsində kart kimi göstər', 'type' => 'bool', 'default' => 0],
            ['name' => 'meta_title', 'label' => 'SEO başlıq', 'type' => 'text', 'i18n' => true, 'tab' => 'seo'],
            ['name' => 'meta_desc', 'label' => 'SEO təsvir', 'type' => 'textarea', 'i18n' => true, 'tab' => 'seo'],
            $sort, $status,
        ],
    ],

    /* ---------------- Sayt ---------------- */
    'menu_items' => [
        'label' => 'Menyu', 'icon' => 'menu', 'group' => 'site',
        'order' => 'sort ASC, id ASC',
        'list' => ['label', 'link', 'parent', 'sort', 'status'],
        'fields' => [
            ['name' => 'label', 'label' => 'Ad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'link', 'label' => 'Link', 'type' => 'link', 'required' => true],
            ['name' => 'parent', 'label' => 'Üst bənd (seçsəniz, bu bənd həmin bəndin açılan alt menyusunda görünür)', 'type' => 'select',
             'table' => 'menu_items', 'display' => 'label', 'where' => 'parent = 0'],
            ['name' => 'new_tab', 'label' => 'Yeni pəncərədə aç', 'type' => 'bool'],
            $sort, $status,
        ],
    ],
];
