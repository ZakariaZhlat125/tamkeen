<?php
// Rebrand visible content in the `tamkeen` database copy. Never point this at ejaabi_ejabie.
$db = 'tamkeen';
$pdo = new PDO("mysql:host=127.0.0.1;dbname=$db;charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'tamkeen') exit("wrong db\n");

$tables = ['setting_translations', 'slider_translations', 'page_translations', 'pages', 'webinar_translations',
    'webinar_extra_descriptions', 'certificate_template_translations', 'maincategories', 'branch_showcase_items'];
$domain = 'tamkeen-training.com';
$keepUrl = '~https?:(?:\\\\?/){2}(?:www\.|canada\.)?ejaabi\.com(?:\\\\?/)(?:public(?:\\\\?/)(?:uploads|images|assets|store)|image)[^\s"\'<>)]*~u';
$rules = [
    '~\s*\((?:Ejaabi|إيجابي|إيجابى)(?:\s*-\s*[^)]{0,40})?\)~u' => '',
    '~التفاعل\s+ال[إا]يجاب[يى]~u' => 'تمكين',
    '~(?i)positive\s+interaction~u' => 'Tamkeen',
    '~EJAABI~' => 'TAMKEEN',
    '~Ejaabi~' => 'Tamkeen',
    '~\b(?:fosan|Jawaher|admin\.ca|Info)@ejaabi\.com~u' => "info@$domain",
    '~\b([\w.-]+)@(?:demo\.)?ejaabi\.com~u' => "$1@$domain",
    '~@ejaabi\.com~u' => "@$domain",
    '~ejaabi-online\.com~u' => $domain,
    // internal page links -> relative, so they work on whatever domain the demo runs on
    '~https?:(?:\\\\?/){2}(?:www\.|canada\.)?ejaabi\.com(\\\\?/)~u' => '$1',
];
function fix(string $s, array $rules, string $keepUrl): string {
    $kept = [];
    $s = preg_replace_callback($keepUrl, function ($m) use (&$kept) { $kept[] = $m[0]; return "\x01" . (count($kept) - 1) . "\x01"; }, $s);
    foreach ($rules as $rx => $rep) $s = preg_replace($rx, $rep, $s);
    return preg_replace_callback("~\x01(\d+)\x01~", fn($m) => $kept[(int)$m[1]], $s);
}
function walk($v, $rules, $keepUrl) {
    if (is_string($v)) return fix($v, $rules, $keepUrl);
    if (is_array($v)) { foreach ($v as $k => $x) $v[$k] = walk($x, $rules, $keepUrl); }
    return $v;
}
$total = 0;
foreach ($tables as $t) {
    $cols = $pdo->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='$db' AND TABLE_NAME='$t' AND DATA_TYPE IN ('varchar','text','mediumtext','longtext','json')")->fetchAll(PDO::FETCH_COLUMN);
    if (!$cols) continue;
    $n = 0;
    foreach ($pdo->query("SELECT id, `" . implode('`,`', $cols) . "` FROM `$t`", PDO::FETCH_ASSOC) as $row) {
        $set = [];
        foreach ($cols as $c) {
            $v = $row[$c];
            if ($v === null || $v === '') continue;
            $j = json_decode($v, true);
            $new = (is_array($j)) ? json_encode(walk($j, $rules, $keepUrl)) : fix($v, $rules, $keepUrl);
            if (is_array($j) && json_encode($j) === $new) continue; // unchanged JSON: keep original formatting
            if ($new !== $v) $set[$c] = $new;
        }
        if ($set) {
            $sql = "UPDATE `$t` SET " . implode(',', array_map(fn($c) => "`$c`=?", array_keys($set))) . " WHERE id=?";
            $pdo->prepare($sql)->execute([...array_values($set), $row['id']]);
            $n++;
        }
    }
    echo str_pad($t, 36) . " rows updated: $n\n";
    $total += $n;
}
echo "total rows: $total\n";
