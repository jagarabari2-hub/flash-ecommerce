<?php
/**
 * Generates a neutral SVG placeholder for products/categories without an image.
 * Standalone on purpose: no session or database needed.
 * All text is XML-escaped, so it cannot be used to inject markup.
 */
$text = isset($_GET['text']) && is_string($_GET['text']) ? mb_substr($_GET['text'], 0, 28) : 'No image';
$safe = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=86400');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'");

echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300" role="img" aria-label="{$safe}">
  <rect width="400" height="300" fill="#eef1f4"/>
  <g fill="none" stroke="#9aa5b1" stroke-width="3" stroke-linejoin="round" transform="translate(170 85)">
    <rect x="0" y="0" width="60" height="60" rx="6"/><circle cx="18" cy="18" r="6"/><path d="M0 48 20 30l14 14 10-8 16 16"/>
  </g>
  <text x="200" y="205" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" fill="#5b6773">{$safe}</text>
</svg>
SVG;
