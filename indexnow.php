<?php
/**
 * IndexNow – שולח ל-Bing (וגם ל-Yandex ולשאר המנועים שתומכים) את כל הכתובות במפת האתר.
 * הפעלה: לפתוח בדפדפן https://plumberinsecond.com/indexnow.php?run=8cee569309c1a9c934da103d0adc08a6
 * להריץ שוב בכל פעם שמוסיפים או משנים דפים באתר.
 */

$key  = '8cee569309c1a9c934da103d0adc08a6';
$host = 'plumberinsecond.com';

header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');

if (($_GET['run'] ?? '') !== $key) {
    http_response_code(403);
    exit("Forbidden\n");
}

// קריאת הכתובות ממפת האתר
$sitemap = @file_get_contents(__DIR__ . '/sitemap.xml');
if ($sitemap === false) {
    $sitemap = @file_get_contents("https://$host/sitemap.xml");
}
if (!$sitemap) {
    exit("לא הצלחתי לקרוא את sitemap.xml\n");
}
preg_match_all('#<loc>\s*([^<\s]+)\s*</loc>#i', $sitemap, $m);
$urls = array_values(array_unique($m[1]));
if (!$urls) {
    exit("לא נמצאו כתובות במפת האתר\n");
}

$payload = json_encode([
    'host'        => $host,
    'key'         => $key,
    'keyLocation' => "https://$host/$key.txt",
    'urlList'     => $urls,
], JSON_UNESCAPED_SLASHES);

$ch = curl_init('https://api.indexnow.org/indexnow');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json; charset=utf-8'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 20,
]);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err  = curl_error($ch);
curl_close($ch);

echo "נשלחו " . count($urls) . " כתובות\n";
echo "קוד תגובה: $code\n";
if ($err) echo "שגיאה: $err\n";
echo ($code == 200 || $code == 202)
    ? "הצליח ✔ (200 או 202 = התקבל)\n"
    : "לא הצליח – 403 = קובץ המפתח לא נמצא באתר, 422 = כתובת לא שייכת לאתר\n";
echo "\n" . implode("\n", $urls) . "\n";
