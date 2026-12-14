<?php
declare(strict_types=1);

function categories_of(string $pole): array
{
    $st = db()->prepare('SELECT c.*, (SELECT COUNT(*) FROM items i WHERE i.category_id = c.id) AS n
                         FROM categories c WHERE c.pole = ? ORDER BY c.is_default DESC, c.name');
    $st->execute([$pole]);
    return $st->fetchAll();
}

function category_get(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM categories WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function category_default_id(string $pole): int
{
    $st = db()->prepare('SELECT id FROM categories WHERE pole = ? AND is_default = 1');
    $st->execute([$pole]);
    return (int)$st->fetchColumn();
}

function category_check_name(string $pole, string $raw, ?int $exceptId = null): array
{
    $name = trim(preg_replace('/\s+/u', ' ', $raw) ?? '');
    if ($name === '') return [$name, '', 'Indiquez un nom.'];
    if (mb_strlen($name) > 60) return [$name, '', 'Nom trop long (60 caractères maximum).'];
    $slug = slugify($name);
    $st = db()->prepare('SELECT id FROM categories WHERE pole = ? AND slug = ?');
    $st->execute([$pole, $slug]);
    $found = $st->fetchColumn();
    if ($found !== false && (int)$found !== $exceptId) return [$name, $slug, 'Une catégorie porte déjà ce nom dans ce pôle.'];
    return [$name, $slug, null];
}

function price_parse(string $raw): string|null|false
{
    $s = trim(str_replace(['€', "\u{a0}", ' '], '', $raw));
    if ($s === '') return null;
    $s = str_replace(',', '.', $s);
    if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $s)) return false;
    return number_format((float)$s, 2, '.', '');
}

function price_fmt(null|string|float|int $p): string
{
    if ($p === null || $p === '') return '';
    $f = (float)$p;
    $txt = fmod($f, 1.0) == 0.0 ? number_format($f, 0, ',', "\u{202f}") : number_format($f, 2, ',', "\u{202f}");
    return $txt . "\u{a0}€";
}

function price_input(null|string|float|int $p): string
{
    if ($p === null || $p === '') return '';
    $f = (float)$p;
    return fmod($f, 1.0) == 0.0 ? (string)(int)$f : number_format($f, 2, ',', '');
}

function specs_parse(string $text): array
{
    $out = [];
    foreach (preg_split('/\R/u', $text) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (($pos = mb_strpos($line, ':')) !== false) {
            $k = trim(mb_substr($line, 0, $pos));
            $v = trim(mb_substr($line, $pos + 1));
        } else {
            [$k, $v] = ['', $line];
        }
        $out[] = ['k' => mb_substr($k, 0, 60), 'v' => mb_substr($v, 0, 200)];
        if (count($out) >= 20) break;
    }
    return $out;
}

function specs_decode(?string $json): array
{
    $a = json_decode((string)$json, true);
    return is_array($a) ? array_values(array_filter($a, 'is_array')) : [];
}

function specs_to_text(array $specs): string
{
    return implode("\n", array_map(fn($s) => ($s['k'] ?? '') !== '' ? $s['k'] . ' : ' . ($s['v'] ?? '') : ($s['v'] ?? ''), $specs));
}

function item_get(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM items WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function item_images(int $itemId): array
{
    $st = db()->prepare('SELECT id, file, position FROM item_images WHERE item_id = ? ORDER BY position, id');
    $st->execute([$itemId]);
    return $st->fetchAll();
}

function item_delete(int $id): void
{
    $files = array_column(item_images($id), 'file');
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM item_images WHERE item_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM items WHERE id = ?')->execute([$id]);
    $pdo->commit();
    foreach ($files as $f) image_delete_files($f);
}

function item_images_renumber(int $itemId): void
{
    $pdo = db();
    $up = $pdo->prepare('UPDATE item_images SET position = ? WHERE id = ?');
    foreach (item_images($itemId) as $i => $img) $up->execute([$i, $img['id']]);
}

function en_short(string $raw, int $max, string $label): array
{
    $t = trim(preg_replace('/\s+/u', ' ', $raw) ?? '');
    if (mb_strlen($t) > $max) return [$t, $label . ' trop long (' . $max . ' caractères maximum).'];
    return [$t, null];
}
