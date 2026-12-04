<?php
/**
 * Pixora - Dynamic Template Preview Generator
 * Generates a colorful SVG-based preview image for templates that don't have one.
 * Usage: <img src="assets/images/default_preview.php?name=Template+Name&count=4">
 */
header('Content-Type: image/svg+xml');

$name  = htmlspecialchars($_GET['name'] ?? 'Template', ENT_XML1);
$count = max(2, min(4, (int)($_GET['count'] ?? 4)));

$gradients = [
    ['#FF9BD2', '#C084FC'],
    ['#C084FC', '#7DD3FC'],
    ['#7DD3FC', '#FF9BD2'],
    ['#FDBA74', '#F472B6'],
];
$g = $gradients[array_rand($gradients)];

$slotHeight = $count === 2 ? 140 : ($count === 3 ? 90 : 65);
$slotGap    = 8;
$totalH     = ($slotHeight + $slotGap) * $count - $slotGap;
$startY     = (300 - $totalH) / 2;

$slots = '';
for ($i = 0; $i < $count; $i++) {
    $y = $startY + $i * ($slotHeight + $slotGap);
    $opacity = 0.25 + ($i * 0.15);
    $slots .= "<rect x='20' y='{$y}' width='110' height='{$slotHeight}' rx='8' fill='white' fill-opacity='{$opacity}'/>";
}

echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="150" height="300" viewBox="0 0 150 300">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$g[0]}"/>
      <stop offset="100%" stop-color="{$g[1]}"/>
    </linearGradient>
  </defs>
  <rect width="150" height="300" rx="12" fill="url(#bg)"/>
  {$slots}
  <text x="75" y="285" text-anchor="middle" font-family="sans-serif" font-size="9" fill="white" fill-opacity="0.9">{$name}</text>
</svg>
SVG;
