<?php
require __DIR__ . '/includes/layout.php';
header('Content-Type: text/plain; charset=utf-8');
$out = "User-agent: *\nAllow: /\nDisallow: /thank-you/\nDisallow: /lead.php\nDisallow: /indexnow.php\n\n";
// סורקים של מנועי בינה מלאכותית – מותרים במפורש
foreach (['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'meta-webindexer', 'meta-externalagent', 'meta-externalfetcher'] as $bot) {
    $out .= "User-agent: $bot\nAllow: /\nDisallow: /thank-you/\nDisallow: /lead.php\n\n";
}
$out .= "Sitemap: " . abs_url('/sitemap.xml') . "\n";
echo $out;
