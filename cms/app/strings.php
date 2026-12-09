<?php
/**
 * İnterfeys mətnlərinin standart dəyərləri (az/en/ru).
 * Admin paneldə "Tərcümələr" bölməsindən dəyişdirilə bilər, dəyişikliklər bazada saxlanılır.
 * Şərh sətirləri (// ...) admin paneldə bölmə başlığı kimi göstərilir.
 */
defined('ROOT') || exit;

return [
    // Ümumi
    'home'            => ['az' => 'Ana səhifə', 'en' => 'Home', 'ru' => 'Главная'],
    'skip'            => ['az' => 'Məzmuna keç', 'en' => 'Skip to content', 'ru' => 'Перейти к содержанию'],
    'menu'            => ['az' => 'Menyu', 'en' => 'Menu', 'ru' => 'Меню'],
    'language'        => ['az' => 'Dil', 'en' => 'Language', 'ru' => 'Язык'],
    'contact_btn'     => ['az' => 'Satış şöbəsi', 'en' => 'Contact Sales', 'ru' => 'Отдел продаж'],
    'scroll'          => ['az' => 'Aşağı', 'en' => 'Scroll', 'ru' => 'Вниз'],
    'request_quote'   => ['az' => 'Qiymət təklifi istə', 'en' => 'Request a Quote', 'ru' => 'Запросить предложение'],
    'all_products'    => ['az' => 'Bütün məhsullar', 'en' => 'View all products', 'ru' => 'Вся продукция'],
    'view_product'    => ['az' => 'Məhsula bax', 'en' => 'View product', 'ru' => 'Подробнее'],
    'read_more'       => ['az' => 'Məqaləni oxu', 'en' => 'Read article', 'ru' => 'Читать статью'],
    'back_insights'   => ['az' => 'Bütün məqalələr', 'en' => 'All insights', 'ru' => 'Все статьи'],
    'min_read'        => ['az' => 'dəq oxu', 'en' => 'min read', 'ru' => 'мин чтения'],
    'sources'         => ['az' => 'Mənbələr', 'en' => 'Sources', 'ru' => 'Источники'],
    'stats_label'     => ['az' => 'Rəqəmlərlə Bionut', 'en' => 'Bionut in numbers', 'ru' => 'Bionut в цифрах'],
    'not_found_h'     => ['az' => 'Səhifə tapılmadı', 'en' => 'Page not found', 'ru' => 'Страница не найдена'],
    'not_found_p'     => ['az' => 'Axtardığınız səhifə köçürülüb və ya artıq mövcud deyil.', 'en' => 'The page you are looking for has moved or no longer exists.', 'ru' => 'Страница, которую вы ищете, перемещена или больше не существует.'],
    'back_home'       => ['az' => 'Ana səhifəyə qayıt', 'en' => 'Back to home', 'ru' => 'На главную'],

    // Footer
    'footer_company'  => ['az' => 'Şirkət', 'en' => 'Company', 'ru' => 'Компания'],
    'footer_products' => ['az' => 'Məhsullar', 'en' => 'Products', 'ru' => 'Продукция'],
    'footer_contact'  => ['az' => 'Əlaqə', 'en' => 'Contact', 'ru' => 'Контакты'],
    'address'         => ['az' => 'Ünvan', 'en' => 'Address', 'ru' => 'Адрес'],
    'phone'           => ['az' => 'Telefon', 'en' => 'Phone', 'ru' => 'Телефон'],
    'email'           => ['az' => 'E-poçt', 'en' => 'Email', 'ru' => 'Эл. почта'],
    'azerbaijan'      => ['az' => 'Azərbaycan', 'en' => 'Azerbaijan', 'ru' => 'Азербайджан'],

    // Məhsullar
    'moisture'        => ['az' => 'Nəmlik', 'en' => 'Moisture', 'ru' => 'Влажность'],
    'calibers'        => ['az' => 'Kalibrlər', 'en' => 'Calibers', 'ru' => 'Калибры'],
    'sizes'           => ['az' => 'Hissəcik ölçüləri', 'en' => 'Particle sizes', 'ru' => 'Размер частиц'],
    'packaging'       => ['az' => 'Qablaşdırma', 'en' => 'Packaging', 'ru' => 'Упаковка'],
    'applications'    => ['az' => 'İstifadə sahələri', 'en' => 'Applications', 'ru' => 'Области применения'],
    'origin'          => ['az' => 'Mənşə', 'en' => 'Origin', 'ru' => 'Происхождение'],
    'upon_request'    => ['az' => 'Sorğu əsasında', 'en' => 'Upon request', 'ru' => 'По запросу'],
    'spec_table'      => ['az' => 'Texniki spesifikasiya', 'en' => 'Technical specification', 'ru' => 'Техническая спецификация'],
    'spec_full'       => ['az' => 'Ətraflı məhsul spesifikasiyası', 'en' => 'Detailed product specification', 'ru' => 'Подробная спецификация продукта'],
    'spec_param'      => ['az' => 'Göstərici', 'en' => 'Parameter', 'ru' => 'Показатель'],
    'spec_result'     => ['az' => 'Faktiki nəticə', 'en' => 'Real result', 'ru' => 'Фактический результат'],
    'spec_norm'       => ['az' => 'Norma', 'en' => 'Norm', 'ru' => 'Норма'],
    'spec_method'     => ['az' => 'Analiz metodu', 'en' => 'Method of analysis', 'ru' => 'Метод анализа'],
    'download_spec'   => ['az' => 'Məhsul spesifikasiyasını yüklə', 'en' => 'Download product specification', 'ru' => 'Скачать спецификацию'],
    'print_spec'      => ['az' => 'Çap et / PDF kimi saxla', 'en' => 'Print / save as PDF', 'ru' => 'Печать / сохранить в PDF'],
    'spec_doc'        => ['az' => 'Məhsul spesifikasiyası', 'en' => 'Product specification', 'ru' => 'Спецификация продукта'],
    'related'         => ['az' => 'Oxşar məhsullar', 'en' => 'Related products', 'ru' => 'Похожие продукты'],
    'product_of'      => ['az' => 'Məhsul', 'en' => 'Product', 'ru' => 'Продукт'],

    // Sertifikatlar
    'cert_number'     => ['az' => 'Sertifikat №', 'en' => 'Certificate No.', 'ru' => '№ сертификата'],
    'cert_issuer'     => ['az' => 'Verən qurum', 'en' => 'Issued by', 'ru' => 'Орган сертификации'],
    'cert_valid'      => ['az' => 'Qüvvədədir', 'en' => 'Valid until', 'ru' => 'Действителен до'],
    'cert_view'       => ['az' => 'Sertifikata bax', 'en' => 'View certificate', 'ru' => 'Смотреть сертификат'],
    'cert_request'    => ['az' => 'Nüsxəsini istə', 'en' => 'Request a copy', 'ru' => 'Запросить копию'],
    'cert_request_msg'=> ['az' => 'Zəhmət olmasa, %s sertifikatınızın nüsxəsini göndərin.', 'en' => 'Please send us a copy of your %s certificate.', 'ru' => 'Пожалуйста, пришлите копию вашего сертификата %s.'],
    'new_tab'         => ['az' => 'yeni tabda açılır', 'en' => 'opens in a new tab', 'ru' => 'откроется в новой вкладке'],

    // Haqqımızda
    'mission_vision'  => ['az' => 'Missiya və vizyon', 'en' => 'Mission & vision', 'ru' => 'Миссия и видение'],

    // Əlaqə forması
    'details_h'       => ['az' => 'Əlaqə məlumatları', 'en' => 'Contact details', 'ru' => 'Контактные данные'],
    'f_name'          => ['az' => 'Ad, soyad', 'en' => 'Full name', 'ru' => 'Имя и фамилия'],
    'f_company'       => ['az' => 'Şirkət', 'en' => 'Company', 'ru' => 'Компания'],
    'f_email'         => ['az' => 'İş e-poçtu', 'en' => 'Business email', 'ru' => 'Рабочий e-mail'],
    'f_phone'         => ['az' => 'Telefon', 'en' => 'Phone', 'ru' => 'Телефон'],
    'f_country'       => ['az' => 'Ölkə', 'en' => 'Country', 'ru' => 'Страна'],
    'f_product'       => ['az' => 'Maraqlandığınız məhsul', 'en' => 'Product of interest', 'ru' => 'Интересующий продукт'],
    'f_any'           => ['az' => 'Bir neçə / hələ dəqiq deyil', 'en' => 'Several / not sure yet', 'ru' => 'Несколько / пока не определились'],
    'f_volume'        => ['az' => 'Təxmini həcm (MT)', 'en' => 'Estimated volume (MT)', 'ru' => 'Ориентировочный объём (MT)'],
    'f_message'       => ['az' => 'Mesaj', 'en' => 'Message', 'ru' => 'Сообщение'],
    'f_message_ph'    => ['az' => 'Spesifikasiya, kalibr, qablaşdırma, təyinat limanı, çatdırılma vaxtı…', 'en' => 'Specification, caliber, packaging, destination port, delivery timing…', 'ru' => 'Спецификация, калибр, упаковка, порт назначения, сроки поставки…'],
    'f_submit'        => ['az' => 'Sorğunu göndər', 'en' => 'Send enquiry', 'ru' => 'Отправить запрос'],
    'f_sending'       => ['az' => 'Göndərilir…', 'en' => 'Sending…', 'ru' => 'Отправка…'],
    'f_note'          => ['az' => 'Sorğunuz birbaşa satış komandamıza (%s) göndərilir.', 'en' => 'Your enquiry goes directly to our sales team (%s).', 'ru' => 'Ваш запрос поступит напрямую в наш отдел продаж (%s).'],
    'f_required'      => ['az' => 'Zəhmət olmasa, tələb olunan sahələri düzgün doldurun.', 'en' => 'Please fill in the required fields correctly.', 'ru' => 'Пожалуйста, правильно заполните обязательные поля.'],
    'f_success'       => ['az' => 'Təşəkkür edirik! Sorğunuz göndərildi. Satış komandamız bir iş günü ərzində sizinlə əlaqə saxlayacaq.', 'en' => 'Thank you! Your enquiry has been sent. Our sales team will reply within one business day.', 'ru' => 'Спасибо! Ваш запрос отправлен. Наш отдел продаж ответит в течение одного рабочего дня.'],
    'f_expired'       => ['az' => 'Sessiyanın vaxtı bitib. Səhifəni yeniləyib yenidən göndərin.', 'en' => 'Your session has expired. Please reload the page and try again.', 'ru' => 'Сессия истекла. Обновите страницу и попробуйте снова.'],
    'f_too_many'      => ['az' => 'Çox sayda sorğu göndərildi. Bir az sonra yenidən cəhd edin.', 'en' => 'Too many enquiries. Please try again a little later.', 'ru' => 'Слишком много запросов. Попробуйте немного позже.'],
    'f_subject'       => ['az' => 'Qiymət sorğusu', 'en' => 'Quote request', 'ru' => 'Запрос предложения'],
    // Səhifələr (siyasətlər)
    'doc_download'    => ['az' => 'Sənədi yüklə', 'en' => 'Download document', 'ru' => 'Скачать документ'],
    'doc_print'       => ['az' => 'Çap et', 'en' => 'Print', 'ru' => 'Печать'],
    'policies'        => ['az' => 'Siyasətlərimiz', 'en' => 'Our policies', 'ru' => 'Наши политики'],
    'read_more'       => ['az' => 'Oxu', 'en' => 'Read', 'ru' => 'Читать'],
    'map_title'       => ['az' => 'Bionut-un Zarağan, Qəbələdəki yeri', 'en' => 'Bionut location in Zaragan, Gabala', 'ru' => 'Расположение Bionut в Зарагане, Габала'],
];
