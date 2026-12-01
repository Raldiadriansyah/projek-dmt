<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/sitemap.xml', function () {
    if (ob_get_level() > 0 && ob_get_length() > 0) {
        ob_clean();
    }

    $url = htmlspecialchars(url('/'), ENT_XML1, 'UTF-8');
    $lastmod = now()->toDateString();

    $xml = implode("\n", [
        '<?xml version="1.0" encoding="UTF-8"?>',
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        '    <url>',
        "        <loc>{$url}</loc>",
        "        <lastmod>{$lastmod}</lastmod>",
        '        <changefreq>weekly</changefreq>',
        '        <priority>1.0</priority>',
        '    </url>',
        '</urlset>',
    ]);

    return response(ltrim($xml), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/robots.txt', function () {
    $sitemapUrl = url('/sitemap.xml');

    $content = implode("\n", [
        'User-agent: *',
        'Allow: /',
        '',
        "Sitemap: {$sitemapUrl}",
    ]);

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');
