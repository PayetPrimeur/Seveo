<?php
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tr(string $tag, string $fr, string $en, array $attrs = []): string
{
    $a = '';
    foreach ($attrs as $k => $v) $a .= ' ' . $k . '="' . e((string)$v) . '"';
    return '<' . $tag . $a . ' data-fr="' . e($fr) . '" data-en="' . e($en) . '">' . $fr . '</' . $tag . '>';
}

function trdb(string $tag, string $fr, ?string $en, array $attrs = [], bool $multiline = false): string
{
    $f = fn(string $t): string => $multiline ? nl2br(e($t)) : e($t);
    $en = trim((string)$en);
    return tr($tag, $f($fr), $f($en !== '' ? $en : $fr), $attrs);
}

function asset(string $path): string
{
    $f = WWW_DIR . '/' . $path;
    return '/' . $path . (is_file($f) ? '?v=' . filemtime($f) : '');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s));
    $s = strtr($s, ['à'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o',
                    'ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','œ'=>'oe','æ'=>'ae','ñ'=>'n']);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-') ?: 'item';
}

function render(string $view, array $vars = [], array $page = []): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP_DIR . '/views/' . $view . '.php';
    $content = ob_get_clean();
    require APP_DIR . '/views/layout.php';
}

function not_found(): never
{
    http_response_code(404);
    render('404', [], seo_for('404') + ['noindex' => true]);
    exit;
}
