<?php
/* תבנית לדף שירות (דף נחיתה). כל תיקיית שירות מכילה index.php קצר שקורא לקובץ הזה. */
require_once __DIR__ . '/layout.php';

function render_service($slug) {
    $all = require __DIR__ . '/service-pages.php';
    if (!isset($all[$slug])) { http_response_code(404); require __DIR__ . '/../404.php'; return; }
    $s = $all[$slug];
    $path = "/$slug/";
    $faqs = array_merge($s['faq'], [
        ['לאילו ערים אתם מגיעים?', 'ל' . cities_list_text() . '. גרים בעיר אחרת? התקשרו ונבדוק.'],
        ['יש אחריות על העבודה?', 'כן, יש אחריות מלאה על כל עבודה שאנחנו מבצעים. תנאי האחריות מופיעים בהצעת המחיר.'],
    ]);
    $service = [
        '@context' => 'https://schema.org', '@type' => 'Service',
        'name' => $s['name'], 'serviceType' => $s['name'], 'url' => abs_url($path),
        'description' => $s['desc'], 'provider' => business_schema(),
        'areaServed' => array_map(function ($c) { return ['@type' => 'City', 'name' => $c['name']]; }, array_values(CITIES)),
    ];
    page_head([
        'title' => $s['title'] . ' | ' . SITE_NAME,
        'description' => $s['desc'],
        'path' => $path,
        'preload_hero' => true,
        'schema' => [$service, breadcrumb_schema(['דף הבית' => '/', $s['name'] => $path]), faq_schema($faqs)],
    ]);
    $issues = ['drain-unblocking' => 'סתימה', 'boiler-repair' => 'דוד מים', 'toilet-cistern' => 'אסלה / ניאגרה', 'faucets' => 'ברז או סוללה', 'pipe-repair' => 'שיפוץ או החלפת צנרת'];
    hero($s['h1a'], $s['h1b'], $s['sub'], $issues[$slug] ?? '');
    ?>
<section class="local service-detail" id="details">
<div class="container">
<nav class="breadcrumb" aria-label="מיקום באתר"><a href="/">דף הבית</a> / <span><?= e($s['name']) ?></span></nav>
<div class="service-detail-grid">
<div class="local-text">
<h2><?= e($s['name']) ?> – מה כולל השירות</h2>
<p><?= e($s['intro']) ?></p>
<ul class="local-seen">
<?php foreach ($s['includes'] as $i): ?>
<li><?= e($i) ?></li>
<?php endforeach; ?>
</ul>
<h3><?= e($s['signs_title']) ?></h3>
<ul class="local-seen">
<?php foreach ($s['signs'] as $i): ?>
<li><?= e($i) ?></li>
<?php endforeach; ?>
</ul>
<p>כדאי לקרוא גם: <a href="/guides/<?= e($s['guide']) ?>/"><?= e(GUIDES[$s['guide']]) ?></a>.</p>
</div>
<img class="service-detail-img" src="/assets/<?= e($s['img']) ?>.webp" srcset="/assets/<?= e($s['img']) ?>-sm.webp 480w, /assets/<?= e($s['img']) ?>-md.webp 640w, /assets/<?= e($s['img']) ?>.webp 800w" sizes="(max-width: 700px) 92vw, 520px" alt="<?= e($s['name']) ?> – <?= e(SITE_NAME) ?>" width="800" height="600" loading="lazy" decoding="async">
</div>
</div>
</section>
<?php
    emergency_section();
    how_section();
    why_section();
    reviews_section();
    areas_section();
    guides_section();
    faq_section($faqs);
    cta_strip();
    contact_section();
    page_end();
}
