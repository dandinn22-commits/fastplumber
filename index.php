<?php
require_once __DIR__ . '/includes/layout.php';

$faqs = home_faqs();
page_head([
    'title' => 'אינסטלטור במרכז – פתיחת סתימות, דודים וביובית | ' . SITE_NAME,
    'description' => 'אינסטלטור בתל אביב, רמת גן, גבעתיים, פתח תקווה, ראשון לציון ועוד ערים במרכז: פתיחת סתימות, תיקון דודים, ניאגרות סמויות, ברזים וביובית. מחיר מראש, אחריות מלאה והגעה עד ' . ARRIVAL_TIME . '.',
    'path' => '/',
    'preload_hero' => true,
    'schema' => [business_schema(), faq_schema($faqs)],
]);

hero('אינסטלטור מקצועי במרכז', 'הגעה עד ' . ARRIVAL_TIME,
    'סתימות, דודים, ניאגרות, ברזים וביובית – צוות אינסטלציה מנוסה בכל אזור המרכז, עם אחריות מלאה על כל עבודה. משאירים פרטים ומקבלים הצעת מחיר.');

emergency_section();
services_section();
photos_section();
how_section();
why_section();
reviews_section();
areas_section();
guides_section();
faq_section($faqs);
cta_strip();
contact_section();
page_end();
