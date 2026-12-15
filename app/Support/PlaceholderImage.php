<?php

namespace App\Support;

/**
 * Generates the abstract SVG artwork used for demo products and store logos,
 * so the seeded marketplace looks complete without shipping binary assets.
 */
class PlaceholderImage
{
    /** @var array<int, array{0: string, 1: string, 2: string}> */
    private const PALETTES = [
        ['#0f172a', '#1d4ed8', '#38bdf8'],
        ['#312e81', '#6d28d9', '#c084fc'],
        ['#0b3b2e', '#047857', '#34d399'],
        ['#4a1d1d', '#b91c1c', '#fb923c'],
        ['#3f1d38', '#be185d', '#f472b6'],
        ['#1c2b3a', '#0e7490', '#67e8f9'],
        ['#3b2f10', '#a16207', '#fbbf24'],
        ['#241a3a', '#4338ca', '#a5b4fc'],
    ];

    public static function product(string $seed, int $palette): string
    {
        [$dark, $mid, $light] = self::PALETTES[$palette % count(self::PALETTES)];
        $r = hexdec(substr(md5($seed), 0, 4)) % 1000;

        $shapes = '';
        for ($i = 0; $i < 4; $i++) {
            $cx = 100 + (($r * ($i + 3) * 37) % 600);
            $cy = 120 + (($r * ($i + 5) * 53) % 560);
            $radius = 60 + (($r * ($i + 1) * 29) % 190);
            $opacity = 0.10 + ($i * 0.06);
            $shapes .= sprintf(
                '<circle cx="%d" cy="%d" r="%d" fill="%s" opacity="%.2f"/>',
                $cx, $cy, $radius, $light, $opacity
            );
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800" role="img">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$dark}"/>
      <stop offset="55%" stop-color="{$mid}"/>
      <stop offset="100%" stop-color="{$light}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="800" fill="url(#bg)"/>
  {$shapes}
  <path d="M0 640 Q200 540 400 620 T800 560 L800 800 L0 800 Z" fill="{$dark}" opacity="0.35"/>
  <circle cx="640" cy="170" r="46" fill="#ffffff" opacity="0.18"/>
</svg>
SVG;
    }

    public static function logo(string $seed, int $palette): string
    {
        [$dark, $mid, $light] = self::PALETTES[$palette % count(self::PALETTES)];
        $r = hexdec(substr(md5($seed), 0, 4)) % 500;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="200" height="200" role="img">
  <defs>
    <linearGradient id="lg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$mid}"/>
      <stop offset="100%" stop-color="{$light}"/>
    </linearGradient>
  </defs>
  <rect width="200" height="200" rx="44" fill="url(#lg)"/>
  <circle cx="{40 + $r % 40}" cy="{150 - $r % 30}" r="{54 + $r % 26}" fill="{$dark}" opacity="0.28"/>
  <circle cx="{140 - $r % 30}" cy="{60 + $r % 30}" r="{34 + $r % 20}" fill="#ffffff" opacity="0.22"/>
</svg>
SVG;
    }
}
