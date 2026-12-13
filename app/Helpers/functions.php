<?php

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function cfg(string $k)
{
    static $c;
    $c ??= require __DIR__ . '/../../config/config.php';
    return $c[$k];
}

function rp($n): string
{
    return 'Rp ' . number_format((float) $n, 0, ',', '.');
}

function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $scriptDir = rtrim($scriptDir, '/');
    $reqUri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    if (
        str_ends_with($scriptDir, '/public')
        && !str_contains($reqUri, '/public/')
        && !str_ends_with($reqUri, '/public')
    ) {
        $base = substr($scriptDir, 0, -7);
    } else {
        $base = $scriptDir;
    }
    return $base;
}

function url(string $p = 'home'): string
{
    $base = base_url();
    if ($p === '' || $p === 'home') {
        return $base . '/index.php';
    }
    return $base . '/index.php?p=' . $p;
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $full = __DIR__ . '/../../public/' . $path;
    $v = is_file($full) ? '?v=' . filemtime($full) : '';
    return base_url() . '/' . $path . $v;
}

function redir(string $p): never
{
    header('Location: ' . url($p));
    exit;
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf'] ??= '') . '">';
}

function flash(?string $m = null, string $t = 'success'): ?array
{
    if ($m !== null) {
        $_SESSION['flash'] = [$m, $t];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function view(string $__viewName, array $__viewData = []): void
{
    extract($__viewData, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../../resources/views/' . $__viewName . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../../resources/views/' . (str_starts_with($__viewName, 'admin/') ? 'admin/layout' : 'layout') . '.php';
}
