<?php
/**
 * Entity təriflərindən verilənlər bazası sxemini yaradır (MySQL və SQLite).
 */
defined('ROOT') || exit;

function schema_column_type(array $f, string $driver): string
{
    $my = $driver !== 'sqlite';
    switch ($f['type']) {
        case 'number':
        case 'bool':
            return $my ? 'INT NOT NULL DEFAULT ' . (int)($f['default'] ?? 0) : 'INTEGER NOT NULL DEFAULT ' . (int)($f['default'] ?? 0);
        case 'select':
            if (!empty($f['table'])) {
                return $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';
            }
            return $my ? "VARCHAR(100) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        case 'datetime':
            return $my ? 'DATETIME NULL' : 'TEXT NULL';
        case 'html':
        case 'textarea':
        case 'lines':
        case 'images':
        case 'code':
            return $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
        case 'slug':
            return $my ? "VARCHAR(191) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        default:
            return $my ? "VARCHAR(500) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    }
}

/** @return string[] SQL əmrləri */
function schema_sql(array $entities, string $driver): array
{
    $my = $driver !== 'sqlite';
    $pk = $my ? 'id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $ts = $my ? 'DATETIME NULL' : 'TEXT NULL';
    $sql = [];

    foreach ($entities as $table => $def) {
        $cols = [$pk];
        $idx = [];
        foreach ($def['fields'] as $f) {
            $names = !empty($f['i18n']) ? array_map(fn($l) => $f['name'] . '_' . $l, array_keys(LANGS)) : [$f['name']];
            foreach ($names as $n) {
                $cols[] = $n . ' ' . schema_column_type($f, $driver);
                if ($f['type'] === 'slug') {
                    $idx[] = $n;
                }
            }
        }
        $cols[] = 'created_at ' . $ts;
        $cols[] = 'updated_at ' . $ts;
        $sql[] = "CREATE TABLE IF NOT EXISTS $table (\n  " . implode(",\n  ", $cols) . "\n)$tail";
        foreach ($idx as $c) {
            $sql[] = "CREATE INDEX idx_{$table}_{$c} ON $table ($c)";
        }
    }

    $text = $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
    $vc = function (int $n) use ($my): string {
        return $my ? "VARCHAR($n) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    };
    $v45 = $vc(45); $v60 = $vc(60); $v100 = $vc(100); $v150 = $vc(150); $v190 = $vc(190);
    $v200 = $vc(200); $v255 = $vc(255); $v300 = $vc(300); $v500 = $vc(500); $v5 = $vc(5);
    $int = $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';

    $sql[] = "CREATE TABLE IF NOT EXISTS users (\n  $pk,\n  name $v150,\n  email $v190,\n  password $v255,\n  last_login $ts,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE UNIQUE INDEX idx_users_email ON users (email)";
    $sql[] = "CREATE TABLE IF NOT EXISTS settings (\n  k " . ($my ? 'VARCHAR(100) NOT NULL PRIMARY KEY' : 'TEXT PRIMARY KEY') . ",\n  v $text\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS translations (\n  k " . ($my ? 'VARCHAR(100) NOT NULL PRIMARY KEY' : 'TEXT PRIMARY KEY') . ",\n  " . implode(",\n  ", array_map(fn($l) => "$l $text", array_keys(LANGS))) . "\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS messages (\n  $pk,\n  name $v200,\n  company $v200,\n  email $v200,\n  phone $v60,\n  country $v100,\n  product $v200,\n  volume $v100,\n  subject $v300,\n  message $text,\n  source $v300,\n  lang $v5,\n  ip $v45,\n  is_read $int,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS login_attempts (\n  $pk,\n  ip $v45,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS media (\n  $pk,\n  path $v500,\n  name $v300,\n  mime $v100,\n  size $int,\n  created_at $ts\n)$tail";

    return $sql;
}

/** Kodun tələb etdiyi sxem versiyası. Entity-lərə yeni cədvəl/sütun əlavə edəndə artırın. */
const SCHEMA_VER = 3;

/**
 * Quraşdırılmış saytda bazanı koda uyğunlaşdırır: çatışmayan cədvəlləri və sütunları yaradır,
 * yeni versiyanın ilkin məzmununu (bir dəfə) əlavə edir. Hər sorğuda yalnız bir SELECT işləyir.
 */
function schema_sync(): void
{
    try {
        $ver = (int)DB::val("SELECT v FROM settings WHERE k = 'schema_ver'");
    } catch (Throwable $e) {
        return; // baza hələ quraşdırılmayıb
    }
    if ($ver >= SCHEMA_VER) return;

    $driver = DB::$driver;
    $entities = entities();
    foreach (schema_sql($entities, $driver) as $sql) {
        try { DB::pdo()->exec($sql); } catch (PDOException $e) { /* mövcud indeks */ }
    }
    foreach ($entities as $table => $def) {
        $have = $driver === 'sqlite'
            ? array_column(DB::all('PRAGMA table_info(' . DB::ident($table) . ')'), 'name')
            : array_column(DB::all('SHOW COLUMNS FROM ' . DB::ident($table)), 'Field');
        foreach ($def['fields'] as $f) {
            $names = !empty($f['i18n']) ? array_map(fn($l) => $f['name'] . '_' . $l, array_keys(LANGS)) : [$f['name']];
            foreach ($names as $n) {
                if (!in_array($n, $have, true)) {
                    DB::pdo()->exec('ALTER TABLE ' . DB::ident($table) . ' ADD COLUMN ' . $n . ' ' . schema_column_type($f, $driver));
                }
            }
        }
    }
    if ($ver < 2) schema_seed_v2();
    if ($ver < 3) schema_seed_v3();
    DB::q('DELETE FROM settings WHERE k = ?', ['schema_ver']);
    DB::insert('settings', ['k' => 'schema_ver', 'v' => (string)SCHEMA_VER]);
}

/** v3: komandada Anar İsmayılov birinci, Rahib Rəhimov ikinci */
function schema_seed_v3(): void
{
    DB::q("UPDATE team SET sort = 10 WHERE email = 'anar.ismayilov@bionut.az'");
    DB::q("UPDATE team SET sort = 20 WHERE email = 'rahib.rahimov@bionut.az'");
}

/** v2: Qida təhlükəsizliyi siyasəti səhifəsi və menyuda alt bənd */
function schema_seed_v2(): void
{
    $file = ROOT . '/app/seed/pages.json';
    if (!is_file($file) || DB::val('SELECT COUNT(*) FROM pages')) return;
    $rows = json_decode((string)file_get_contents($file), true) ?: [];
    $parent = (int)DB::val("SELECT id FROM menu_items WHERE link = '@certifications' ORDER BY id LIMIT 1");
    foreach ($rows as $row) {
        $menu = $row['_menu'] ?? null;
        unset($row['_menu']);
        $row['created_at'] = $row['updated_at'] = DB::now();
        $id = DB::insert('pages', $row);
        if ($menu && $parent) {
            DB::insert('menu_items', $menu + ['link' => '@page:' . $id, 'parent' => $parent, 'new_tab' => 0, 'sort' => 10, 'status' => 1,
                'created_at' => DB::now(), 'updated_at' => DB::now()]);
        }
    }
}
