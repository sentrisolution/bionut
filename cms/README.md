# Bionut sayt (PHP + admin panel)

## Quraşdırma (shared hosting)
1. Hostinger hPanel > Fayl meneceri: `public_html`-dəki köhnə statik faylları ehtiyat üçün yükləyib silin, sonra `bionut-cms.zip`-i `public_html`-ə yükləyib orada açın (`.htaccess` faylları daxil).
2. PHP 8.0+ (pdo_mysql və ya pdo_sqlite, mbstring, gd/fileinfo) lazımdır.
3. cPanel-də MySQL bazası və istifadəçi yaradın (və ya SQLite seçin).
4. Brauzerdə `https://bionut.az/install/` açın: baza məlumatlarını, admin e-poçt və şifrəsini yazın, "Saytın hazır məzmununu yüklə" işarəli qalsın.
5. Quraşdırmadan sonra `install/` qovluğunu silin.

6. hPanel-də SSL aktiv olsun. Köhnə `/assets/specs/*.pdf` linkləri avtomatik yeni spesifikasiya səhifələrinə yönlənir.

## İdarəetmə
- Admin: `https://bionut.az/admin/`
- Məhsullar, spesifikasiyalar, şəkillər, sertifikatlar, məqalələr, komanda, menyu, bütün səhifə mətnləri (AZ / EN / RU) paneldən dəyişir.
- Spesifikasiya formatı: `# Bölmə` sətri, sonra `Göstərici | Nəticə | Norma | Metod`.
- "Əlaqə" formasından gələn sorğular paneldə "Müraciətlər" bölməsində saxlanır və `Parametrlər > Əlaqə > Formanın göndəriləcəyi ünvan` ünvanına (info@bionut.az) e-poçtla gedir.
- E-poçtun spam-a düşməməsi üçün `Parametrlər > Əlaqə`-də SMTP (məs. info@bionut.az poçt qutusu) doldurun.

## Səhifələr və menyu
- `Səhifələr` bölməsi: siyasət və digər sərbəst səhifələr (AZ/EN/RU), ünvanı saytın kökündədir (məs. `/food-safety-policy/`). Footer-də və Sertifikatlar səhifəsində göstərilməsi seçilir, PDF əlavə etmək olar.
- `Menyu` bölməsində "Üst bənd" seçilsə, bənd həmin bəndin açılan alt menyusuna düşür.
- Yeni versiya serverə yüklənəndə baza avtomatik yenilənir (yeni cədvəl/sütunlar, ilkin məzmun bir dəfə əlavə olunur).

## Qeyd
`config.php` və `app/data/` serverə məxsusdur, git-ə əlavə edilmir.
