<?php

/** Render a partial: PHP files are executed, HTML files are read as-is. */
function erp_render_partial(string $path): string
{
    if (!is_file($path)) {
        throw new RuntimeException('File tidak ditemukan: ' . $path);
    }

    if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'php') {
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }

    return (string) file_get_contents($path);
}

/**
 * Small layout renderer for the HTML/PHP partials.
 *
 * Replaces {{TITLE}}, {{SIDEBAR}}, {{HEADER}}, and {{CONTENT}} in
 * component/layout.html.
 */
function render_layout(array $options = []): string
{
    $root = dirname(__DIR__);
    $componentDir = $root . DIRECTORY_SEPARATOR . 'component' . DIRECTORY_SEPARATOR;
    $layoutPath = $componentDir . 'layout.html';

    if (!is_file($layoutPath)) {
        throw new RuntimeException('Layout tidak ditemukan.');
    }

    if (array_key_exists('content_html', $options)) {
        $content = (string) $options['content_html'];
    } else {
        $contentPath = $options['content'] ?? $root . DIRECTORY_SEPARATOR . 'section' . DIRECTORY_SEPARATOR . 'accounts.html';
        $content = erp_render_partial($contentPath);
    }

    return strtr(file_get_contents($layoutPath), [
        '{{TITLE}}'   => htmlspecialchars($options['title'] ?? 'Accounts · ERP Software', ENT_QUOTES, 'UTF-8'),
        '{{SIDEBAR}}' => erp_render_partial($componentDir . 'sidebar.html'),
        '{{HEADER}}'  => erp_render_partial($componentDir . 'header.php'),
        '{{CONTENT}}' => $content,
    ]);
}
