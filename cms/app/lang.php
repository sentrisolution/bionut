<?php
/**
 * Dillər və bölmə URL-ləri.
 * AZ saytın kökündədir, EN /en/, RU /ru/ altındadır. Bölmə URL-ləri bütün dillərdə eynidir
 * (köhnə statik saytın ünvanları qorunur).
 * İnterfeys mətnlərini admin paneldə "Tərcümələr" bölməsindən dəyişmək olar.
 */
defined('ROOT') || exit;

const LANGS = ['az' => 'Azərbaycan', 'en' => 'English', 'ru' => 'Русский'];
const LANG_SHORT = ['az' => 'AZ', 'en' => 'EN', 'ru' => 'RU'];
const LANG_LOCALE = ['az' => 'az_AZ', 'en' => 'en_US', 'ru' => 'ru_RU'];
const DEFAULT_LANG = 'az';

/** Bölmə URL seqmentləri: seqment => route (bütün dillər üçün eyni) */
const ROUTES = [
    'about' => 'about',
    'products' => 'products',
    'process-quality' => 'process',
    'certifications' => 'certifications',
    'contact' => 'contact',
    'insights' => 'insights',
];
