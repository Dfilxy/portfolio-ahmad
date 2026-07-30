<?php

$dir = __DIR__ . '/public/images';
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

// 1. Profile Avatar SVG
$avatarSvg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <defs>
    <linearGradient id="bgGlow" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#18181B" />
      <stop offset="50%" stop-color="#09090B" />
      <stop offset="100%" stop-color="#27272A" />
    </linearGradient>
    <linearGradient id="avatarGlow" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#8B5CF6" />
      <stop offset="50%" stop-color="#3B82F6" />
      <stop offset="100%" stop-color="#06B6D4" />
    </linearGradient>
    <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="10" stdDeviation="15" flood-color="#8B5CF6" flood-opacity="0.3"/>
    </filter>
  </defs>
  <rect width="400" height="400" rx="200" fill="url(#bgGlow)" />
  <circle cx="200" cy="200" r="185" fill="none" stroke="url(#avatarGlow)" stroke-width="4" filter="url(#shadow)"/>
  <!-- User Silhouette with Stylized Tech Lines -->
  <g fill="none" stroke="url(#avatarGlow)" stroke-width="3">
    <circle cx="200" cy="145" r="55" fill="#18181B" />
    <path d="M100,320 C100,240 140,220 200,220 C260,220 300,240 300,320 Z" fill="#18181B" />
  </g>
  <!-- Tech Accent Dots & Code Elements -->
  <text x="135" y="360" font-family="monospace" font-size="16" fill="#A855F7" font-weight="bold">&lt;Ahmad Ludfi /&gt;</text>
  <circle cx="100" cy="100" r="4" fill="#3B82F6" />
  <circle cx="300" cy="120" r="6" fill="#8B5CF6" />
  <circle cx="320" cy="280" r="5" fill="#06B6D4" />
</svg>
SVG;
file_put_contents("$dir/profile_photo.svg", $avatarSvg);
file_put_contents("$dir/avatar.svg", $avatarSvg);

// 2. Project Mockup Generator Helper
function makeProjectMockup($title, $sub, $color1, $color2, $type = 'dashboard') {
    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450" width="100%" height="100%">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#09090B" />
      <stop offset="100%" stop-color="#18181B" />
    </linearGradient>
    <linearGradient id="accentGrad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="{$color1}" />
      <stop offset="100%" stop-color="{$color2}" />
    </linearGradient>
    <linearGradient id="cardBg" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#27272A" stop-opacity="0.6"/>
      <stop offset="100%" stop-color="#18181B" stop-opacity="0.8"/>
    </linearGradient>
  </defs>

  <!-- Background -->
  <rect width="800" height="450" fill="url(#bgGrad)" />
  <rect width="800" height="4" fill="url(#accentGrad)" />

  <!-- Window Header Bar -->
  <rect x="30" y="30" width="740" height="390" rx="16" fill="url(#cardBg)" stroke="#3F3F46" stroke-width="1.5"/>
  <rect x="30" y="30" width="740" height="40" rx="16" fill="#18181B" />
  <rect x="30" y="54" width="740" height="16" fill="#18181B" />
  
  <!-- Window Controls -->
  <circle cx="55" cy="50" r="6" fill="#EF4444" />
  <circle cx="75" cy="50" r="6" fill="#F59E0B" />
  <circle cx="95" cy="50" r="6" fill="#10B981" />
  <text x="120" y="54" font-family="sans-serif" font-size="13" fill="#A1A1AA">https://{$sub}.ludfi.com</text>

  <!-- Sidebar -->
  <rect x="45" y="85" width="160" height="320" rx="8" fill="#18181B" opacity="0.7"/>
  <rect x="60" y="105" width="100" height="12" rx="4" fill="url(#accentGrad)" />
  <rect x="60" y="135" width="130" height="8" rx="4" fill="#3F3F46" />
  <rect x="60" y="155" width="110" height="8" rx="4" fill="#27272A" />
  <rect x="60" y="175" width="125" height="8" rx="4" fill="#27272A" />
  <rect x="60" y="195" width="90" height="8" rx="4" fill="#27272A" />

  <!-- Main Content Area -->
  <rect x="220" y="85" width="535" height="320" rx="8" fill="#09090B" opacity="0.5"/>

  <!-- Content Elements -->
  <text x="240" y="120" font-family="sans-serif" font-weight="bold" font-size="20" fill="#F4F4F5">{$title}</text>
  <rect x="240" y="135" width="495" height="2" fill="#27272A" />

  <!-- Metric Cards -->
  <rect x="240" y="155" width="150" height="70" rx="8" fill="#18181B" stroke="#27272A" />
  <text x="255" y="180" font-family="sans-serif" font-size="11" fill="#A1A1AA">TOTAL METRIC</text>
  <text x="255" y="205" font-family="sans-serif" font-weight="bold" font-size="20" fill="{$color1}">98.4%</text>

  <rect x="405" y="155" width="150" height="70" rx="8" fill="#18181B" stroke="#27272A" />
  <text x="420" y="180" font-family="sans-serif" font-size="11" fill="#A1A1AA">LATENCY / SPEED</text>
  <text x="420" y="205" font-family="sans-serif" font-weight="bold" font-size="20" fill="{$color2}">12ms</text>

  <rect x="570" y="155" width="165" height="70" rx="8" fill="#18181B" stroke="#27272A" />
  <text x="585" y="180" font-family="sans-serif" font-size="11" fill="#A1A1AA">SYSTEM STATUS</text>
  <text x="585" y="205" font-family="sans-serif" font-weight="bold" font-size="18" fill="#10B981">● ACTIVE</text>

  <!-- Graph / Visual Element -->
  <rect x="240" y="240" width="495" height="150" rx="8" fill="#18181B" stroke="#27272A" />
  <path d="M260,350 Q320,280 380,320 T500,270 T620,300 T710,250" fill="none" stroke="url(#accentGrad)" stroke-width="3" />
  <circle cx="710" cy="250" r="5" fill="{$color1}" />

  <!-- Grid lines -->
  <line x1="260" y1="280" x2="710" y2="280" stroke="#27272A" stroke-dasharray="4" />
  <line x1="260" y1="320" x2="710" y2="320" stroke="#27272A" stroke-dasharray="4" />
</svg>
SVG;
}

// Generate project thumbnails
file_put_contents("$dir/project_bbca_thumb.svg", makeProjectMockup('BBCA Stock LSTM Prediction', 'bbca-ai', '#8B5CF6', '#3B82F6'));
file_put_contents("$dir/project_gor_thumb.svg", makeProjectMockup('GOR Venue Booking System', 'gor-booking', '#10B981', '#3B82F6'));
file_put_contents("$dir/project_ebook_thumb.svg", makeProjectMockup('Laravel E-Book Platform', 'ebook-store', '#F59E0B', '#EF4444'));
file_put_contents("$dir/project_fastapi_thumb.svg", makeProjectMockup('FastAPI Microservice Engine', 'api-service', '#06B6D4', '#8B5CF6'));
file_put_contents("$dir/project_portfolio_thumb.svg", makeProjectMockup('Personal Portfolio Website', 'ludfi-portfolio', '#EC4899', '#8B5CF6'));

// Generate Gallery SVGs
for ($p = 1; $p <= 5; $p++) {
    for ($g = 1; $g <= 4; $g++) {
        $colors = [
            ['#8B5CF6', '#3B82F6'],
            ['#10B981', '#06B6D4'],
            ['#F59E0B', '#EC4899'],
            ['#3B82F6', '#8B5CF6']
        ];
        $c = $colors[($g - 1) % 4];
        $screenNames = ['Dashboard View', 'Input & Parameters Form', 'Data Processing Table', 'Analytics & Prediction Chart'];
        $svgContent = makeProjectMockup("Project $p - " . $screenNames[$g - 1], "preview-$p-$g", $c[0], $c[1]);
        file_put_contents("$dir/project_{$p}_gallery_{$g}.svg", $svgContent);
    }
}

// Certificate SVGs
function makeCertMockup($title, $issuer, $year) {
    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 420" width="100%" height="100%">
  <defs>
    <linearGradient id="certBg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#18181B" />
      <stop offset="100%" stop-color="#09090B" />
    </linearGradient>
    <linearGradient id="certGold" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#F59E0B" />
      <stop offset="100%" stop-color="#D97706" />
    </linearGradient>
    <linearGradient id="certAccent" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#8B5CF6" />
      <stop offset="100%" stop-color="#3B82F6" />
    </linearGradient>
  </defs>

  <rect width="600" height="420" rx="12" fill="url(#certBg)" stroke="#3F3F46" stroke-width="2"/>
  <rect x="15" y="15" width="570" height="390" rx="8" fill="none" stroke="url(#certGold)" stroke-width="1.5" stroke-dasharray="8 4"/>

  <!-- Badge Seal -->
  <circle cx="300" cy="90" r="35" fill="url(#certGold)"/>
  <polygon points="300,65 310,85 330,85 315,98 320,118 300,105 280,118 285,98 270,85 290,85" fill="#09090B"/>

  <text x="300" y="160" font-family="sans-serif" font-size="14" fill="#A1A1AA" text-anchor="middle" letter-spacing="2">CERTIFICATE OF ACHIEVEMENT</text>
  <text x="300" y="195" font-family="sans-serif" font-weight="bold" font-size="20" fill="#F4F4F5" text-anchor="middle">{$title}</text>
  
  <text x="300" y="235" font-family="sans-serif" font-size="13" fill="#71717A" text-anchor="middle">PROUDLY PRESENTED TO</text>
  <text x="300" y="270" font-family="sans-serif" font-weight="bold" font-size="22" fill="url(#certAccent)" text-anchor="middle">Ahmad Ludfi Ikhwana</text>

  <line x1="150" y1="290" x2="450" y2="290" stroke="#3F3F46" stroke-width="1"/>

  <text x="200" y="330" font-family="sans-serif" font-size="12" fill="#A1A1AA" text-anchor="middle">ISSUER</text>
  <text x="200" y="350" font-family="sans-serif" font-weight="bold" font-size="14" fill="#F4F4F5" text-anchor="middle">{$issuer}</text>

  <text x="400" y="330" font-family="sans-serif" font-size="12" fill="#A1A1AA" text-anchor="middle">YEAR</text>
  <text x="400" y="350" font-family="sans-serif" font-weight="bold" font-size="14" fill="#F4F4F5" text-anchor="middle">{$year}</text>

  <text x="300" y="385" font-family="monospace" font-size="10" fill="#52525B" text-anchor="middle">VERIFIED CREDENTIAL ID: CERT-LUDFI-{$year}</text>
</svg>
SVG;
}

file_put_contents("$dir/cert_ml_specialization.svg", makeCertMockup('Machine Learning Specialization', 'DeepLearning.AI', '2025'));
file_put_contents("$dir/cert_dicoding_backend.svg", makeCertMockup('Backend Developer Expert', 'Dicoding Indonesia', '2024'));
file_put_contents("$dir/cert_sql_master.svg", makeCertMockup('Database & SQL Masterclass', 'Oracle Academy', '2024'));
file_put_contents("$dir/cert_aws_cloud.svg", makeCertMockup('AWS Certified Cloud Practitioner', 'Amazon Web Services', '2024'));

echo "All SVG mockup images generated successfully!\n";
