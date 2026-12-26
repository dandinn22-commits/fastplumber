<?php
/* =====================================================================
   תבניות משותפות לכל הדפים – אינסטלטור ברגע
   ===================================================================== */
require_once __DIR__ . '/config.php';

/* ---------- עזרים ---------- */

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function site_url() {
    if (SITE_URL !== '') return rtrim(SITE_URL, '/');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $host);
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    $local = preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $host);
    return ($https || !$local ? 'https' : 'http') . '://' . $host;
}

function abs_url($path) { return site_url() . $path; }

function wa_link($text = 'היי, אשמח לקבל הצעת מחיר לאינסטלציה') {
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode($text);
}

function years_text() { return YEARS_EXPERIENCE > 0 ? YEARS_EXPERIENCE . ' שנות ניסיון' : 'צוות מקצועי ומנוסה'; }

function cities_list_text($sep = ', ', $last = ' ו') {
    $names = array_column(CITIES, 'name');
    $tail = array_pop($names);
    return implode($sep, $names) . $last . $tail;
}

function json_ld($data) {
    echo '<script type="application/ld+json">' . "\n"
        . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
        . "\n</script>\n";
}

/* ---------- אייקונים ---------- */

function icon($name) {
    $c = '#1A8FE3';
    $f = 'fill="' . $c . '" fill-opacity="0.15"';
    $s = 'stroke="' . $c . '" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
    $icons = [
        // כיור וסתימה
        'drain'  => "<path d=\"M3 10h18v2a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6v-2Z\" $s $f/><path d=\"M12 18v3M9 21h6M8 10V7a3 3 0 0 1 6 0\" $s/><circle cx=\"12\" cy=\"13.5\" r=\"1.2\" fill=\"$c\"/>",
        // טיפת מים – נזילה
        'leak'   => "<path d=\"M12 3s6 6.6 6 11a6 6 0 0 1-12 0c0-4.4 6-11 6-11Z\" $s $f/><path d=\"M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5\" $s/>",
        // ברז
        'faucet' => "<path d=\"M4 9h9a4 4 0 0 1 4 4v1h-4v-1H4z\" $s $f/><path d=\"M8 9V6M5.5 6h5\" $s/><path d=\"M15 17.5c0 1-.7 1.8-1.5 1.8S12 18.5 12 17.5c0-.8 1.5-2.5 1.5-2.5s1.5 1.7 1.5 2.5Z\" $s/>",
        // דוד
        'heater' => "<rect x=\"6\" y=\"3\" width=\"12\" height=\"16\" rx=\"5\" $s $f/><path d=\"M9 19v2M15 19v2\" $s/><circle cx=\"12\" cy=\"9\" r=\"2.2\" $s/><path d=\"M12 9l1-1\" $s/><path d=\"M9.5 14h5\" $s/>",
        // אסלה
        'toilet' => "<path d=\"M5 4h6v6H5z\" $s $f/><path d=\"M4 10h14a2 2 0 0 1 2 2 6 6 0 0 1-6 6h-1l1 3H8l1-3.5A6 6 0 0 1 4 12z\" $s $f/>",
        // צינור
        'pipe'   => "<path d=\"M3 7h9a4 4 0 0 1 4 4v10\" $s/><path d=\"M3 11h8a1 1 0 0 1 1 1v9\" $s/><rect x=\"2\" y=\"5.5\" width=\"3\" height=\"7\" rx=\"1\" $s $f/><rect x=\"10.5\" y=\"18\" width=\"7\" height=\"3\" rx=\"1\" $s $f/>",
        // ניסיון – מפתח שוודי
        'wrench' => "<path d=\"M14.5 3.5a4.5 4.5 0 0 0-4.3 5.8L3.6 15.9a1.9 1.9 0 0 0 2.7 2.7l6.6-6.6a4.5 4.5 0 0 0 5.8-4.3l-2.7 2.7-2.4-.6-.6-2.4 2.7-2.7a4.5 4.5 0 0 0-1.2-.2Z\" $s $f/>",
        // אחריות – מגן
        'shield' => "<path d=\"M12 3 L20 6.5 V12 C20 17 16.5 20.3 12 21.5 C7.5 20.3 4 17 4 12 V6.5 L12 3Z\" $s $f/><path d=\"M9 12 L11 14 L15.5 9.5\" $s/>",
        // ניקיון – ניצוץ
        'clean'  => "<path d=\"M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z\" $s $f/><path d=\"M18 15l.8 2.2L21 18l-2.2.8L18 21l-.8-2.2L15 18l2.2-.8z\" $s/>",
        // זמינות – שעון
        'clock'  => "<circle cx=\"12\" cy=\"12\" r=\"8.5\" $s $f/><path d=\"M12 7.5 V12 L15 14\" $s/>",
    ];
    return '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">' . ($icons[$name] ?? '') . '</svg>';
}

function wa_icon($size = 22) {
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.36 5.07L2 22l5.07-1.33A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2Z" fill="#FFFFFF"/><path d="M17.47 14.38c-.28-.14-1.67-.82-1.93-.92-.26-.1-.45-.14-.64.14-.19.28-.73.92-.9 1.11-.16.19-.33.21-.61.07-.28-.14-1.18-.44-2.25-1.4-.83-.74-1.39-1.66-1.56-1.94-.16-.28-.02-.43.12-.57.13-.13.28-.33.42-.5.14-.16.19-.28.28-.47.09-.19.05-.35-.02-.5-.07-.14-.64-1.55-.88-2.13-.23-.55-.47-.48-.64-.49-.16-.01-.35-.01-.54-.01-.19 0-.5.07-.76.35-.26.28-1 1-1 2.42 0 1.43 1.03 2.81 1.17 3 .14.19 2.03 3.1 4.92 4.35.69.3 1.22.48 1.64.61.69.22 1.32.19 1.81.11.55-.08 1.67-.68 1.9-1.34.24-.65.24-1.21.16-1.34-.07-.12-.26-.19-.54-.33Z" fill="#25D366"/></svg>';
}

function phone_icon($size = 15, $color = '#14181A') {
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8Z" fill="' . $color . '"/></svg>';
}

/* ---------- ראש הדף ---------- */

/**
 * $p: title, description, path, robots, schema (מערך של אובייקטי JSON-LD), body_class, preload_hero, og_type
 */
function page_head(array $p) {
    $title = $p['title'];
    $desc  = $p['description'] ?? '';
    $path  = $p['path'] ?? '/';
    $robots = $p['robots'] ?? 'index, follow';
    $canonical = abs_url($path);
    ?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
<meta charset="UTF-8">
<?php if (GTM_ID): ?>
<!-- Google Tag Manager -->
<script>/* נטען אחרי שהדף מוצג, כדי לא לעכב את התמונה הראשית בנייד. אירועים שקורים לפני כן נשמרים בתור ונשלחים כשהוא נטען */
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var done=false;function go(){if(done)return;done=true;
var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);}
if(d.readyState==='complete'){setTimeout(go,0);}else{w.addEventListener('load',function(){setTimeout(go,0);});}
['pointerdown','keydown','scroll','touchstart'].forEach(function(e){w.addEventListener(e,go,{once:true,passive:true});});
setTimeout(go,4000);
})(window,document,'script','dataLayer','<?= e(GTM_ID) ?>');</script>
<!-- End Google Tag Manager -->
<?php endif; ?>
<?php if (GOOGLE_ADS_ID || GA4_ID): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GOOGLE_ADS_ID ?: GA4_ID) ?>"></script>
<?php endif; ?>
<script>window.SITE_CFG=<?= json_encode([
    'adsId' => GOOGLE_ADS_ID, 'ga4Id' => GA4_ID, 'labels' => ADS_LABELS,
    'sheetUrl' => SHEET_BACKUP_URL, 'wa' => WA_NUMBER, 'phone' => PHONE_DISPLAY, 'phoneTel' => PHONE_TEL,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="/assets/tracking.js?v=<?= @filemtime(__DIR__ . '/../assets/tracking.js') ?>" defer></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>">
<?php endif; ?>
<?php if ($robots === 'index, follow'): ?><link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta name="robots" content="<?= e($robots) ?>">
<?php if (GOOGLE_SITE_VERIFICATION): ?><meta name="google-site-verification" content="<?= e(GOOGLE_SITE_VERIFICATION) ?>">
<?php endif; ?>
<meta name="theme-color" content="#1A8FE3">
<meta property="og:type" content="<?= e($p['og_type'] ?? 'website') ?>">
<meta property="og:locale" content="he_IL">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc): ?><meta property="og:description" content="<?= e($desc) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(abs_url('/assets/og-image.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png">
<link rel="icon" type="image/png" sizes="48x48" href="/assets/favicon-48.png">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
<?php foreach ($p['schema'] ?? [] as $s) json_ld($s); ?>
<link rel="preload" as="font" href="/assets/fonts/heebo-hebrew-wght-normal.woff2" type="font/woff2" crossorigin>
<style><?= inline_css() ?></style>
</head>
<body<?= !empty($p['body_class']) ? ' class="' . e($p['body_class']) . '"' : '' ?>>
<?php if (GTM_ID): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e(GTM_ID) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>
<?php
    site_header();
}


/* ---------- סכמות ---------- */

function business_schema() {
    $areas = [];
    foreach (CITIES as $slug => $c) $areas[] = ['@type' => 'City', 'name' => $c['name'], 'url' => abs_url("/$slug/")];
    $hours = [];
    foreach (HOURS as $h) $hours[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['schema'], 'opens' => $h['open'], 'closes' => $h['close']];
    $offers = [];
    foreach (services() as $s) {
        if ($s['icon'] === 'leak') continue; // איתור נזילות – לא שירות שמקודם
        $offers[] = ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title'], 'description' => $s['text'], 'url' => !empty($s['page']) ? abs_url('/' . $s['page'] . '/') : abs_url('/')]];
    }
    $offers[] = ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'ביובית', 'description' => 'פתיחת סתימות בקו הביוב הראשי, שטיפת קווים בלחץ, ניקוי שורשים וצילום קווי ביוב.', 'url' => abs_url('/biuvit/')]];
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Plumber',
        '@id' => abs_url('/#business'),
        'name' => SITE_NAME,
        'url' => abs_url('/'),
        'logo' => abs_url('/assets/logo-512.png'),
        'image' => [abs_url('/assets/og-image.jpg')],
        'telephone' => PHONE_INTL,
        'email' => CONTACT_EMAIL,
        'taxID' => COMPANY_ID,
        'description' => 'אינסטלטור באזור המרכז עם ' . YEARS_EXPERIENCE . ' שנות ניסיון – פתיחת סתימות, תיקוני דודים (תיקון בלבד), ניאגרות סמויות ואסלות, ברזים וסוללות, תיקוני צנרת ושירותי ביובית. מחיר מראש, אחריות מלאה על כל עבודה, שירות חירום, והגעה עד ' . ARRIVAL_TIME . '.',
        'priceRange' => '₪₪',
        'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'מחוז המרכז', 'addressCountry' => 'IL'],
        'areaServed' => $areas,
        'openingHoursSpecification' => $hours,
        'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => PHONE_INTL, 'contactType' => 'customer service', 'availableLanguage' => 'Hebrew'],
        'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'שירותי אינסטלציה', 'itemListElement' => $offers],
    ];
}

function faq_schema(array $faqs) {
    $items = [];
    foreach ($faqs as $f) $items[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])]];
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items];
}

function breadcrumb_schema(array $crumbs) {
    $items = [];
    $i = 1;
    foreach ($crumbs as $name => $path) $items[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => abs_url($path)];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

/* ---------- כפתורי מברשת ---------- */

function brush_bg($id, $kind) {
    $g = [
        'fill'     => ['#5CB6F2', '#1A8FE3', '#0E5C9E', '#083D6B', '#DDF1FF', 0.5, 0.35],
        'call'     => ['#2B2F31', '#14181A', '#000000', '#000000', '#1A8FE3', 0.55, 0.18],
        'whatsapp' => ['#3EE07F', '#25D366', '#128C4A', '#0B5E30', '#DFFFEA', 0.5, 0.35],
    ][$kind];
    $seed = ['fill' => 7, 'call' => 21, 'whatsapp' => 33][$kind];
    return <<<SVG
<svg class="brush-bg" viewBox="0 0 270 88" preserveAspectRatio="none" aria-hidden="true">
  <defs>
    <filter id="rough$id" x="-30%" y="-60%" width="160%" height="220%">
      <feTurbulence type="fractalNoise" baseFrequency="0.02 0.09" numOctaves="2" seed="$seed" result="noise"/>
      <feDisplacementMap in="SourceGraphic" in2="noise" scale="10" xChannelSelector="R" yChannelSelector="G"/>
    </filter>
    <linearGradient id="grad$id" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$g[0]}"/><stop offset="55%" stop-color="{$g[1]}"/><stop offset="100%" stop-color="{$g[2]}"/>
    </linearGradient>
  </defs>
  <rect x="19" y="34" width="232" height="24" rx="10" fill="{$g[3]}" opacity="{$g[5]}" filter="url(#rough$id)"/>
  <rect x="15" y="18" width="240" height="52" rx="14" fill="url(#grad$id)" filter="url(#rough$id)"/>
  <rect x="31" y="26" width="180" height="9" rx="4" fill="{$g[4]}" opacity="{$g[6]}" filter="url(#rough$id)"/>
</svg>
SVG;
}


/* ---------- עיצוב מוטמע בדף (חוסך בקשה נוספת – הדף מוצג מהר יותר בנייד) ---------- */

function inline_css() {
    static $css = null;
    if ($css !== null) return $css;
    $src = __DIR__ . '/../assets/site.css';
    $cache = __DIR__ . '/../data/site.min.css';
    if (is_file($cache) && filemtime($cache) >= filemtime($src)) return $css = file_get_contents($cache);
    $c = file_get_contents($src);
    $c = preg_replace('~/\*.*?\*/~s', '', $c);
    $c = preg_replace('~\s+~', ' ', $c);
    $c = preg_replace('~\s*([{};,>])\s*~', '$1', $c);
    $c = str_replace(';}', '}', $c);
    $c = str_replace('</', '<\\/', trim($c));
    @file_put_contents($cache, $c);
    return $css = $c;
}

/* ---------- גיבור (חלק עליון) ---------- */


/* ---------- טפסים ---------- */


/* ---------- שירותים ---------- */















/* ---------- סוף הדף ---------- */


/* ---------- סרגל עליון לדפי תוכן ---------- */


/* ---------- שירות חירום ---------- */


/* ---------- תמונות אווירה ---------- */


/* ---------- שאלות נפוצות כלליות ---------- */

function home_faqs() {
    return [
        ['תוך כמה זמן אתם מגיעים?', 'הגעה עד ' . ARRIVAL_TIME . ', בשעות הפעילות. בתקלה דחופה עדיף להתקשר ישירות.'],
        ['אתם נותנים שירות חירום?', 'כן, בשעות הפעילות. בפיצוץ צינור, הצפה או ביוב שעולה – התקשרו. הגעה עד ' . ARRIVAL_TIME . '. עד שנגיע, סגרו את ברז המים הראשי.'],
        ['כמה עולה ביקור של אינסטלטור?', 'המחיר תלוי בסוג התקלה. בשיחה נשאל כמה שאלות, ואם אפשר נבקש תמונה, כדי לתת לכם מחיר לפני שמגיעים.'],
        ['אתם עושים גם ביובית?', 'כן – פותחים סתימות בקו הביוב הראשי, שוטפים קווים בלחץ מים, מנקים שורשים ומצלמים את הקו כדי לראות איפה הבעיה. <a href="/biuvit/">פרטים על שירות הביובית</a>.'],
        ['יודעים מה המחיר לפני שמתחילים?', 'כן. אומרים לכם מראש מה צריך לעשות ומה המחיר – בלי הפתעות.'],
        ['אתם מתקנים דודים?', 'כן – אנחנו מתקנים דודי שמש ודודי חשמל: גוף חימום, תרמוסטט, ברזי דוד ונזילות מהדוד ומהצנרת שלו.'],
        ['יש אחריות על העבודה?', 'כן, יש אחריות מלאה על כל עבודה שאנחנו מבצעים. תנאי האחריות מופיעים בהצעת המחיר.'],
        ['לאילו ערים אתם מגיעים?', 'ל' . cities_list_text() . '. גרים בעיר אחרת? התקשרו ונבדוק.'],
    ];
}

/* ---------- מדריכים ---------- */

function guides_section() { ?>
<section class="guides-home" id="guides">
  <div class="container">
    <h2>מדריכי אינסטלציה לבית</h2>
    <p class="section-sub">מה אפשר לבדוק לבד, ומתי כבר צריך אינסטלטור</p>
    <ul class="guides-list guides-grid">
<?php foreach (array_slice(GUIDES, 0, 3, true) as $slug => $t): ?>
      <li><a href="/guides/<?= $slug ?>/"><img src="/assets/guide-<?= $slug ?>.webp" srcset="/assets/guide-<?= $slug ?>-sm.webp 600w, /assets/guide-<?= $slug ?>.webp 1200w" sizes="(max-width: 700px) 92vw, 380px" alt="" width="1200" height="675" loading="lazy" decoding="async"><strong><?= e($t) ?></strong><span><?= e(GUIDE_BLURBS[$slug] ?? '') ?></span></a></li>
<?php endforeach; ?>
    </ul>
    <p class="guides-more"><a href="/guides/">לכל המדריכים</a></p>
  </div>
</section>
<?php }

/* ===================== עיצוב בסגנון צבע ביתך ===================== */

function site_header() { ?>
<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="/" aria-label="<?= e(SITE_NAME) ?> – דף הבית"><img class="logo-icon" src="/assets/icon.svg" alt="" width="40" height="40"><span class="logo-text">אינסטלטור <span>ברגע</span></span></a>
    <nav class="main-nav" id="mainNav" aria-label="ניווט ראשי">
      <a href="/#services">שירותים</a>
      <a href="/biuvit/">ביובית</a>
      <a href="/#reviews">לקוחות ממליצים</a>
      <a href="/#faq">שאלות נפוצות</a>
      <a href="/guides/">מדריכים</a>
      <a href="#contact">צור קשר</a>
    </nav>
    <a class="btn btn-header-call" href="tel:<?= PHONE_TEL ?>"><span aria-hidden="true">📞</span> <span dir="ltr"><?= PHONE_DISPLAY ?></span></a>
    <button class="nav-toggle" id="navToggle" type="button" aria-label="פתיחת תפריט" aria-expanded="false" aria-controls="mainNav">☰</button>
  </div>
</header>
<?php }

function hero_badges() { ?>
    <ul class="hero-badges">
      <li>🏆 <?= e(years_text()) ?></li>
      <li>⚡ הגעה עד <?= e(ARRIVAL_TIME) ?></li>
      <li>📅 <?= e(AVAILABILITY_BADGE) ?></li>
      <li>💰 מחיר ידוע מראש</li>
      <li>🛡️ אחריות מלאה על העבודה</li>
      <li>🚨 שירות חירום בשעות הפעילות</li>
    </ul>
<?php }

function hero_buttons($formAnchor = '#quoteForm') { ?>
    <div class="hero-ctas">
      <a href="tel:<?= PHONE_TEL ?>" class="btn btn-call">📞 התקשרו עכשיו: <span dir="ltr"><?= PHONE_DISPLAY ?></span></a>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?= wa_icon(20) ?> שלחו הודעה בוואטסאפ</a>
      <a href="<?= $formAnchor ?>" class="btn btn-outline">קבלו הצעת מחיר מהירה</a>
    </div>
<?php }

/* ---------- הירו: פס צבעוני, כותרת, שלושה כפתורים, ומיד אחריו טופס קצר (שם וטלפון) ---------- */
function hero($line1, $line2, $sub, $issue = '') {
    $GLOBALS['main_open'] = true; ?>
<main id="main">
<section class="hero">
  <div class="container">
    <div class="avail-badge"><span class="avail-dot" aria-hidden="true"></span><?= e(AVAILABILITY_BADGE) ?></div>
    <h1><?= e($line1) ?> <span class="highlight"><?= e($line2) ?></span></h1>
    <p class="hero-slogan"><?= e(SITE_TAGLINE) ?></p>
    <p class="hero-sub"><?= e($sub) ?></p>
<?php hero_buttons(); ?>
<?php hero_badges(); ?>
  </div>
</section>
<section class="quick-quote" id="quote">
  <div class="container">
    <div class="quick-quote-card">
      <h2>צריכים אינסטלטור? הגעה עד <?= e(ARRIVAL_TIME) ?></h2>
      <p>השאירו שם וטלפון בלבד – נחזור אליכם בהקדם</p>
<?php lead_form('quoteForm', 'q', 'טופס עליון', true, $issue); ?>
    </div>
  </div>
</section>
<?php }

/* ---------- טפסים ---------- */

function lead_form($formId, $prefix, $source, $quick = false, $issue = '') {
    $nameId = $prefix . 'Name';
    $phoneId = $prefix . 'Phone';
    $issueId = $prefix . 'Issue';
    ?>
<form class="<?= $quick ? 'quick-form' : 'contact-form' ?>" id="<?= $formId ?>" action="/lead.php" method="post" data-source="<?= e($source) ?>" novalidate>
<?php if ($quick): ?>
  <div class="quick-form-row">
    <label class="sr-only" for="<?= $nameId ?>">שם מלא</label>
    <input type="text" id="<?= $nameId ?>" name="name" placeholder="שם מלא" autocomplete="name" maxlength="60">
    <label class="sr-only" for="<?= $phoneId ?>">טלפון</label>
    <input type="tel" enterkeyhint="send" id="<?= $phoneId ?>" name="phone" placeholder="טלפון" autocomplete="tel" inputmode="tel" maxlength="20" aria-describedby="<?= $phoneId ?>Err" required>
  </div>
  <p class="field-error" id="<?= $phoneId ?>Err" hidden>נא להזין מספר טלפון תקין, למשל 050-1234567</p>
  <input type="hidden" name="issue" value="<?= e($issue) ?>">
<?php else: ?>
  <label for="<?= $nameId ?>">שם מלא
    <input type="text" id="<?= $nameId ?>" name="name" placeholder="איך קוראים לך?" autocomplete="name" maxlength="60">
  </label>
  <label for="<?= $phoneId ?>">טלפון
    <input type="tel" enterkeyhint="send" id="<?= $phoneId ?>" name="phone" placeholder="050-0000000" autocomplete="tel" inputmode="tel" maxlength="20" aria-describedby="<?= $phoneId ?>Err" required>
  </label>
  <p class="field-error" id="<?= $phoneId ?>Err" hidden>נא להזין מספר טלפון תקין, למשל 050-1234567</p>
  <label for="<?= $issueId ?>">מה התקלה? <span class="optional">(לא חובה)</span>
    <select id="<?= $issueId ?>" name="issue">
      <option value="">בחרו מהרשימה</option>
      <option>סתימה</option>
      <option>ביובית / ביוב ראשי</option>
      <option>נזילה / רטיבות</option>
      <option>ברז או סוללה</option>
      <option>דוד מים</option>
      <option>אסלה / ניאגרה</option>
      <option>שיפוץ או החלפת צנרת</option>
      <option>אחר</option>
    </select>
  </label>
<?php endif; ?>
  <div class="hp-field" aria-hidden="true"><label for="<?= $prefix ?>Website">אתר</label><input type="text" id="<?= $prefix ?>Website" name="website" tabindex="-1" autocomplete="off"></div>
  <button type="submit" class="btn btn-primary btn-block">קבלו הצעת מחיר מהירה</button>
  <p class="form-error" role="alert" hidden></p>
  <p class="form-consent">בשליחה אתם מסכימים ל<a href="/privacy/">מדיניות הפרטיות</a> ולכך שניצור איתכם קשר.</p>
</form>
<?php }

/* ---------- שירותים ---------- */

function services() {
    return [
        ['icon' => 'drain',  'emoji' => '🪠', 'title' => 'פתיחת סתימות',      'text' => 'כיורים, מקלחות, אסלות וקווי ביוב – פותחים את הסתימה ובודקים למה היא נוצרה.', 'guide' => 'blocked-drain', 'page' => 'drain-unblocking'],
        ['icon' => 'heater', 'emoji' => '🔥', 'title' => 'תיקוני דודים',      'text' => 'דודי שמש ודודי חשמל: גוף חימום, תרמוסטט, ברזי דוד וצנרת הדוד.', 'guide' => 'water-heater', 'page' => 'boiler-repair'],
        ['icon' => 'toilet', 'emoji' => '🚽', 'title' => 'אסלות וניאגרות',    'text' => 'ניאגרה שלא מפסיקה לזרום, ניאגרה סמויה, אסלה שזזה או דולפת.', 'guide' => 'concealed-cistern', 'page' => 'toilet-cistern'],
        ['icon' => 'faucet', 'emoji' => '🚰', 'title' => 'ברזים וסוללות',     'text' => 'תיקון ברז מטפטף, החלפת סוללה במטבח או במקלחת, והתקנת ברזים חדשים.', 'guide' => 'dripping-tap', 'page' => 'faucets'],
        ['icon' => 'pipe',   'emoji' => '🔧', 'title' => 'תיקוני צנרת',       'text' => 'פיצוץ צינור, החלפת צנרת ישנה, והכנה למטבח או לאמבטיה חדשים.', 'guide' => 'renovation-plumbing', 'page' => 'pipe-repair'],
        ['icon' => 'sewer',  'emoji' => '🚛', 'title' => 'ביובית',            'text' => 'סתימה בקו הביוב הראשי, שטיפת קווים בלחץ מים וצילום הקו.', 'guide' => 'when-sewer-truck', 'page' => 'biuvit'],
    ];
}

function services_section($cityIn = '') { ?>
<section class="services" id="services">
<div class="container">
<h2>מה אנחנו מתקנים<?= $cityIn ? ' ' . e($cityIn) : '' ?></h2>
<div class="cards">
<?php foreach (services() as $i => $s): ?>
<a class="card card-<?= $i % 4 + 1 ?>" href="/<?= $s['page'] ?>/">
<div class="card-icon" aria-hidden="true"><?= $s['emoji'] ?></div>
<h3><?= e($s['title']) ?></h3>
<p><?= e($s['text']) ?></p>
<span class="card-more">לפרטים ←</span>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php }

function how_section() { ?>
<section class="how" id="how">
<div class="container">
<h2>איך זה עובד?</h2>
<ol class="steps-list">
<li><span class="step-num">1</span><h3>משאירים פרטים</h3><p>בטופס, בטלפון או בווטסאפ. אפשר לצרף תמונה או סרטון קצר של התקלה.</p></li>
<li><span class="step-num">2</span><h3>מקבלים הצעת מחיר</h3><p>חוזרים אליכם עם מחיר ברור, לפני שמגיעים.</p></li>
<li><span class="step-num">3</span><h3>מתקנים ומשאירים נקי</h3><p>מגיעים עד <?= e(ARRIVAL_TIME) ?>, מתקנים, בודקים שהכול עובד ומנקים אחרינו.</p></li>
</ol>
</div>
</section>
<?php }

function why_section() { ?>
<section class="advantages" id="why">
  <div class="container">
    <h2>למה לבחור באינסטלטור ברגע?</h2>
    <div class="adv-grid">
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">💰</span><h3>מחיר ידוע מראש</h3><p>אומרים מה צריך לעשות ומה המחיר – לפני שמתחילים. בלי הפתעות.</p></div>
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">⚡</span><h3>הגעה עד <?= e(ARRIVAL_TIME) ?></h3><p>בשעות הפעילות. אפשר גם לתאם הגעה בזמן שנוח לכם.</p></div>
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">📅</span><h3>זמינים מהיום להיום</h3><p>ברוב המקרים מטפלים בתקלה עוד באותו יום.</p></div>
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">🛡️</span><h3>אחריות מלאה</h3><p>על כל עבודה שאנחנו מבצעים.</p></div>
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">🧹</span><h3>עבודה נקייה</h3><p>מגינים על הרצפה והארונות ומשאירים את המקום מסודר.</p></div>
      <div class="adv-item"><span class="adv-emoji" aria-hidden="true">🏆</span><h3><?= e(years_text()) ?></h3><p>בתיקוני אינסטלציה בבתים ובעסקים במרכז.</p></div>
    </div>
  </div>
</section>
<?php }

function reviews_section() {
    if (!REVIEWS) return; ?>
<section class="reviews" id="reviews">
  <div class="container">
    <h2>לקוחות ממליצים</h2>
    <div class="carousel">
      <button class="carousel-btn" id="carPrev" type="button" aria-label="ביקורת קודמת">›</button>
      <div class="carousel-viewport">
        <div class="carousel-track" id="carTrack">
<?php foreach (REVIEWS as $r): $stars = max(1, min(5, (int)($r['stars'] ?? 5))); ?>
          <div class="review-card" dir="rtl"><div class="review-box">
            <div class="stars" aria-label="<?= $stars ?> מתוך 5"><?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?></div>
            <p><?= e($r['text']) ?></p>
            <div class="review-name"><?= e($r['name']) ?><?php if (!empty($r['city'])): ?><span class="review-city"> · <?= e($r['city']) ?></span><?php endif; ?></div>
          </div></div>
<?php endforeach; ?>
        </div>
      </div>
      <button class="carousel-btn" id="carNext" type="button" aria-label="ביקורת הבאה">‹</button>
    </div>
    <div class="carousel-dots" id="carDots"></div>
  </div>
</section>
<?php }

function areas_section($currentSlug = '') { ?>
<section class="areas" id="areas">
  <div class="container">
    <h2>אזורי שירות</h2>
    <ul class="areas-list">
<?php foreach (CITIES as $slug => $c): if ($slug === $currentSlug) continue; ?>
      <li><a href="/<?= $slug ?>/">אינסטלטור <?= e($c['in']) ?></a></li>
<?php endforeach; ?>
    </ul>
    <p class="areas-note">לא מצאתם את העיר שלכם? <a href="tel:<?= PHONE_TEL ?>">התקשרו</a> ונבדוק אם אנחנו מגיעים גם אליכם.</p>
  </div>
</section>
<?php }

function faq_items(array $faqs) {
    foreach ($faqs as $f): ?>
<details class="faq-item">
<summary><?= e($f[0]) ?></summary>
<p><?= $f[1] ?></p>
</details>
<?php endforeach;
}

function faq_section(array $faqs) { ?>
<section class="faq" id="faq">
<div class="container">
<h2>שאלות נפוצות</h2>
<div class="faq-list">
<?php faq_items($faqs); ?>
</div>
<p class="faq-more">רוצים לדעת עוד? <a href="/guides/">כל המדריכים שלנו</a></p>
</div>
</section>
<?php }

function cta_strip() { ?>
<section class="cta-strip">
  <div class="container">
    <h2>יש תקלה? בואו נפתור אותה <span class="highlight">היום</span></h2>
    <p>התקשרו, כתבו בווטסאפ או השאירו פרטים – הגעה עד <?= e(ARRIVAL_TIME) ?></p>
<?php hero_buttons('#contact'); ?>
  </div>
</section>
<?php }

function hours_lines() {
    foreach (HOURS as $h): ?>
          <li><span><?= e($h['days']) ?></span><span dir="ltr"><?= $h['open'] ?> – <?= $h['close'] ?></span></li>
<?php endforeach;
}

function contact_section() { ?>
<section class="contact" id="contact">
  <div class="container contact-inner">
    <div class="contact-info">
      <h2>דברו איתנו</h2>
      <p>ספרו לנו בקצרה מה התקלה ונחזור אליכם עם הצעת מחיר. בתקלה דחופה – עדיף להתקשר.</p>
      <a href="tel:<?= PHONE_TEL ?>" class="btn btn-call-solid btn-block">📞 <span dir="ltr"><?= PHONE_DISPLAY ?></span></a>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-block"><?= wa_icon(20) ?> שלחו הודעה בוואטסאפ</a>
      <ul class="hours-list" aria-label="שעות פעילות">
<?php hours_lines(); ?>
      </ul>
      <p class="area-note">📍 מגיעים לכל אזור המרכז</p>
    </div>
<?php lead_form('contactForm', 'c', 'טופס תחתון'); ?>
  </div>
</section>
<?php }

/* ---------- כפתורים צפים (וואטסאפ, חיוג, נגישות) – כמו בצבע ביתך ---------- */
function floating_buttons() { ?>
<div class="floating-buttons">
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="float-btn float-whatsapp" aria-label="וואטסאפ"><?= wa_icon(28) ?></a>
  <a href="tel:<?= PHONE_TEL ?>" class="float-btn float-call" aria-label="התקשרו"><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z" fill="#fff"/></svg></a>
  <button type="button" class="float-btn float-access" id="accessToggle" aria-label="פתיחת תפריט נגישות" aria-expanded="false" aria-controls="accessPanel"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" aria-hidden="true"><circle cx="12" cy="4.6" r="2" fill="#fff"/><path d="M4.5 8.5c5 1.3 10 1.3 15 0M12 9.8V14l-3 6.5M12 14l3 6.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
</div>
<?php }

function access_widget() { ?>
<div class="access-panel" id="accessPanel">
  <h4>אפשרויות נגישות</h4>
  <button type="button" data-action="font-up">הגדלת טקסט A+</button>
  <button type="button" data-action="font-down">הקטנת טקסט A-</button>
  <button type="button" data-action="contrast">ניגודיות גבוהה</button>
  <button type="button" data-action="reset">איפוס תצוגה</button>
</div>
<?php }

function site_footer() { ?>
<footer class="site-footer">
<div class="container">
<p class="footer-brand"><img src="/assets/icon.svg" alt="" width="34" height="34" loading="lazy"> <?= e(SITE_NAME) ?> · אינסטלציה לבית ולעסק באזור המרכז</p>
<nav class="footer-cities" aria-label="אזורי שירות">
<?php foreach (CITIES as $slug => $c): ?>
<a href="/<?= $slug ?>/">אינסטלטור <?= e($c['in']) ?></a>
<?php endforeach; ?>
</nav>
<p class="footer-links"><?php foreach (services() as $sv): ?><a href="/<?= $sv['page'] ?>/"><?= e($sv['title']) ?></a> · <?php endforeach; ?><a href="/guides/">מדריכים</a></p>
<p class="footer-links"><a href="tel:<?= PHONE_TEL ?>" dir="ltr"><?= PHONE_DISPLAY ?></a> · <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a> · <a href="/accessibility/">הצהרת נגישות</a> · <a href="/privacy/">מדיניות פרטיות</a></p>
<p class="footer-copy"><?php if (COMPANY_ID): ?>ח.פ <?= e(COMPANY_ID) ?> · <?php endif; ?>© <?= date('Y') ?> <?= e(SITE_NAME) ?></p>
</div>
</footer>
<?php }

/* ---------- סוף הדף ---------- */

function page_end($anchor = '#quoteForm') {
    if (!empty($GLOBALS['main_open'])) echo "</main>\n";
    site_footer();
    floating_buttons();
    access_widget(); ?>
<script src="/assets/site.js?v=<?= @filemtime(__DIR__ . '/../assets/site.js') ?>"></script>
<script src="/lead-alerts.js?v=1" data-brand="אינסטלטור ברגע" defer></script>
</body>
</html>
<?php }

/* ---------- בדפי תוכן הכותרת העליונה כבר מוצגת מ-page_head ---------- */

function topbar() {}

/* ---------- שירות חירום ---------- */

function emergency_section($cityIn = '') { ?>
<section class="emergency" id="emergency">
  <div class="container emergency-inner">
    <div class="emergency-text">
      <div class="emergency-tag">🚨 שירות חירום</div>
      <h2>פיצוץ צינור או הצפה<?= $cityIn ? ' ' . e($cityIn) : '' ?>? התקשרו עכשיו</h2>
      <p>בתקלה דחופה לא ממלאים טופס – מתקשרים. עד שנגיע: סגרו את ברז המים הראשי, ואם המים מגיעים לשקעים – נתקו את החשמל בלוח.</p>
      <ul>
        <li>פיצוץ צינור ונזילה חזקה</li>
        <li>הצפה בדירה או בחצר</li>
        <li>ביוב שעולה מהאסלה או מהמקלחת</li>
        <li>אין מים בכל הבית</li>
      </ul>
    </div>
    <div class="emergency-box">
      <p class="em-label">קו חירום</p>
      <a class="emergency-call" href="tel:<?= PHONE_TEL ?>" dir="ltr"><?= PHONE_DISPLAY ?></a>
      <a class="em-wa" href="<?= e(wa_link('היי, יש לי תקלה דחופה באינסטלציה')) ?>" target="_blank" rel="noopener"><?= wa_icon(20) ?> שלחו סרטון של התקלה בווטסאפ</a>
    </div>
  </div>
</section>
<?php }

/* ---------- תמונות מהשטח ---------- */

function photos_section() {
    $photos = [
        ['drain', 'אינסטלטור פותח סתימה בכיור בחדר רחצה', 'פתיחת סתימות'],
        ['heater', 'בדיקת דוד שמש על גג בניין', 'תיקוני דודים'],
        ['toilet', 'התקנת אסלה תלויה בחדר רחצה משופץ', 'אסלות וניאגרות'],
        ['shower', 'התקנת סוללה במקלחת', 'ברזים וסוללות'],
        ['kitchen', 'תיקון צנרת מתחת לכיור במטבח', 'תיקוני צנרת'],
        ['leak', 'בדיקת רטיבות בקיר', 'תיקון נזילות'],
    ]; ?>
<section class="gallery" id="photos">
  <div class="container">
    <h2>אינסטלציה בכל חלקי הבית</h2>
    <p class="section-sub">מהמטבח וחדר הרחצה ועד הדוד על הגג</p>
    <div class="gallery-grid">
<?php foreach ($photos as $p): ?>
      <figure class="gallery-item"><img src="/assets/photo-<?= $p[0] ?>.webp" srcset="/assets/photo-<?= $p[0] ?>-sm.webp 600w, /assets/photo-<?= $p[0] ?>.webp 1200w" sizes="(max-width: 700px) 92vw, 360px" alt="<?= e($p[1]) ?>" width="1200" height="900" loading="lazy" decoding="async"><figcaption><?= e($p[2]) ?></figcaption></figure>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php }
