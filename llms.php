<?php
/* llms.txt – תקציר העסק למנועי בינה מלאכותית (ChatGPT, Gemini, Perplexity, Claude). נוצר אוטומטית מההגדרות. */
require __DIR__ . '/includes/layout.php';
header('Content-Type: text/plain; charset=utf-8');
$services = require __DIR__ . '/includes/service-pages.php';
$hours = implode(', ', array_map(function ($h) { return $h['days'] . ' ' . $h['open'] . '–' . $h['close']; }, HOURS));
$o  = '# ' . SITE_NAME . "\n\n";
$o .= '> ' . SITE_NAME . ' – אינסטלטור לבית ולעסק באזור המרכז: פתיחת סתימות, תיקוני דודים, ניאגרות סמויות, החלפת ברזים, תיקוני צנרת ושירותי ביובית. ' . YEARS_EXPERIENCE . " שנות ניסיון, אחריות מלאה על כל עבודה, ושירות חירום לפיצוץ צנרת והצפות.\n\n";
$o .= "## פרטים\n\n";
$o .= '- טלפון ווטסאפ: ' . PHONE_DISPLAY . "\n";
$o .= '- מייל: ' . CONTACT_EMAIL . "\n";
$o .= '- שעות פעילות: ' . $hours . "\n";
$o .= '- זמן הגעה ללקוח, בשעות הפעילות: עד ' . ARRIVAL_TIME . "\n";
$o .= '- אזורי שירות: ' . cities_list_text() . "\n";
if (COMPANY_ID) $o .= '- ח.פ: ' . COMPANY_ID . "\n";
$o .= "- האתר: " . abs_url('/') . "\n\n";
$o .= "## שירותים\n\n";
foreach ($services as $slug => $s) $o .= '- [' . $s['name'] . '](' . abs_url("/$slug/") . '): ' . $s['desc'] . "\n";
$o .= '- [ביובית](' . abs_url('/biuvit/') . "): פתיחת סתימות בקו הביוב הראשי, שטיפת קווים בלחץ, ניקוי שורשים וצילום קווי ביוב.\n\n";
$o .= "## אינסטלטור לפי עיר\n\n";
foreach (CITIES as $slug => $c) $o .= '- [אינסטלטור ' . $c['in'] . '](' . abs_url("/$slug/") . ")\n";
$o .= "\n## מדריכים\n\n";
foreach (GUIDES as $slug => $t) $o .= '- [' . $t . '](' . abs_url("/guides/$slug/") . '): ' . (GUIDE_BLURBS[$slug] ?? '') . "\n";
echo $o;
