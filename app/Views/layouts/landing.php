<?php
$title = (string) ($metaTitle ?? config('app.name', 'SMS Portal'));
$description = (string) ($metaDescription ?? 'Android tabanlı SMS Gateway Platformu');
$keywords = (string) ($metaKeywords ?? '');
$robots = (string) ($metaRobots ?? 'index,follow');
$canonical = (string) ($canonicalUrl ?? route_url('/'));
$ogImageUrl = (string) ($ogImage ?? route_url('/assets/images/landing-seo-cover.svg'));
$ogSiteName = (string) ($siteName ?? config('app.name', 'SMS Portal'));
$schemas = is_array($seoSchemas ?? null) ? $seoSchemas : [];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="keywords" content="<?= e($keywords) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="theme-color" content="#073b4c">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="tr-TR" href="<?= e($canonical) ?>">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($ogSiteName) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0b132b;
            --muted: #4c5a77;
            --line: rgba(11, 19, 43, 0.12);
            --accent: #0ea5a4;
            --accent-2: #f59e0b;
            --surface: #f7fafc;
        }

        body {
            font-family: "Manrope", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 5%, rgba(14, 165, 164, 0.18), transparent 30%),
                radial-gradient(circle at 90% 12%, rgba(245, 158, 11, 0.14), transparent 28%),
                linear-gradient(180deg, #f8fbff 0%, #f4f7fb 45%, #eff4f9 100%);
        }

        .hero-font {
            font-family: "Space Grotesk", sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--line);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(10px);
        }

        .soft-grid {
            background-image:
                linear-gradient(to right, rgba(11, 19, 43, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(11, 19, 43, 0.06) 1px, transparent 1px);
            background-size: 22px 22px;
        }

        .spotlight {
            position: relative;
            overflow: hidden;
        }

        .spotlight::after {
            content: "";
            position: absolute;
            inset: -30% auto auto -20%;
            width: 460px;
            height: 460px;
            background: radial-gradient(circle, rgba(14, 165, 164, 0.25), rgba(14, 165, 164, 0));
            pointer-events: none;
        }

        .feature-ring {
            border: 1px solid rgba(14, 165, 164, 0.24);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(255, 255, 255, 0.84));
        }
    </style>
    <?php foreach ($schemas as $schema): ?>
        <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endforeach; ?>
</head>
<body>
    <?= $content ?>
</body>
</html>
