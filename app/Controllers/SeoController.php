<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class SeoController extends Controller
{
    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /dashboard\n";
        echo "Disallow: /profile\n";
        echo "Disallow: /devices\n";
        echo "Disallow: /contacts\n";
        echo "Disallow: /sms\n";
        echo "Disallow: /billing/pay/\n";
        echo "Disallow: /api/v1/\n";
        echo "Sitemap: " . route_url('/sitemap.xml') . "\n";
    }

    public function sitemap(): void
    {
        $urls = [
            route_url('/'),
            route_url('/login'),
            route_url('/register'),
            route_url('/forgot-password'),
            route_url('/kullanici-sozlesmesi'),
        ];

        header('Content-Type: application/xml; charset=utf-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

        foreach ($urls as $url) {
            $escaped = htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
            echo "  <url>\n";
            echo "    <loc>{$escaped}</loc>\n";
            echo '    <lastmod>' . date('Y-m-d') . "</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        echo "</urlset>";
    }
}
