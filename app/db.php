<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $c = config('db');
    if (($c['driver'] ?? '') === 'sqlite') {
        $dir = dirname($c['path']);
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $pdo = new PDO('sqlite:' . $c['path']);
        $pdo->exec('PRAGMA foreign_keys = ON');
    } else {
        $pdo = new PDO(
            sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $c['host'], $c['name']),
            $c['user'],
            $c['pass']
        );
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    migrate($pdo, (string)$c['driver']);
    return $pdo;
}

function migrate(PDO $pdo, string $driver): int
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS migrations (id INT NOT NULL PRIMARY KEY, applied_at VARCHAR(19) NOT NULL)');
    $done = (int)$pdo->query('SELECT COALESCE(MAX(id), 0) FROM migrations')->fetchColumn();

    $files = glob(APP_DIR . '/schema/*.' . $driver . '.sql') ?: [];
    sort($files);
    $applied = 0;
    foreach ($files as $file) {
        $id = (int)substr(basename($file), 0, 3);
        if ($id <= $done) continue;
        $sql = preg_replace('/^\s*--.*$/m', '', (string)file_get_contents($file));
        foreach (preg_split('/;\s*(?:\r?\n|$)/', (string)$sql) as $stmt) {
            if (trim($stmt) !== '') $pdo->exec($stmt);
        }
        $pdo->prepare('INSERT INTO migrations (id, applied_at) VALUES (?, ?)')->execute([$id, now()]);
        $applied++;
    }
    if ($applied > 0 || (int)$pdo->query('SELECT COUNT(*) FROM categories WHERE is_default = 1')->fetchColumn() < count(poles())) {
        ensure_default_categories($pdo);
    }
    return $applied;
}

function ensure_default_categories(PDO $pdo): void
{
    $has = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE pole = ? AND is_default = 1');
    $ins = $pdo->prepare('INSERT INTO categories (pole, name, slug, is_default, position, created_at) VALUES (?, ?, ?, 1, 0, ?)');
    foreach (poles() as $slug => $p) {
        $has->execute([$slug]);
        if ((int)$has->fetchColumn() === 0) {
            $name = html_entity_decode($p['short'][0]);
            $ins->execute([$slug, $name, slugify($name), now()]);
        }
    }

    $en = $pdo->prepare("UPDATE categories SET name_en = ? WHERE pole = ? AND is_default = 1 AND name_en = ''");
    foreach (poles() as $slug => $p) $en->execute([html_entity_decode($p['short'][1]), $slug]);
}
