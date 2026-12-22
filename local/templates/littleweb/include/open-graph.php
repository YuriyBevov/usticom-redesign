<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// Метаданные страницы и канонический URL известны после выполнения компонентов.
$APPLICATION->AddBufferContent(static function () use ($APPLICATION): string {
    if (http_response_code() >= 300 || (defined('ERROR_404') && ERROR_404 === 'Y')) {
        return '';
    }

    $siteUrl = 'https://usticom.ru';
    $siteName = 'Юстиком';
    $canonical = (string)$APPLICATION->GetProperty('canonical');
    $title = $APPLICATION->GetTitle('title', true) ?: $siteName;
    $description = trim(strip_tags((string)$APPLICATION->GetProperty('description')));
    $image = trim((string)$APPLICATION->GetPageProperty('og_image'));
    if ($image === '') {
        $image = '/web-app-manifest-512x512.png';
    }
    if (str_starts_with($image, '//')) {
        $image = 'https:' . $image;
    } elseif (str_starts_with($image, '/')) {
        $image = $siteUrl . $image;
    }

    $properties = [
        'og:image' => $image,
        'og:site_name' => $siteName,
        'og:title' => $title,
        'og:description' => $description ?: 'Аудиторские, бухгалтерские, юридические и консультационные услуги компании «Юстиком».',
        'og:type' => $APPLICATION->GetPageProperty('og_type', 'website'),
        'og:url' => $canonical,
    ];
    $tags = [];
    foreach ($properties as $property => $value) {
        $content = htmlspecialcharsbx(html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($property === 'og:image') {
            // Оптимизатор изображений подменяет исходные абсолютные URL на пути локального WebP-кеша.
            $content = preg_replace('/\.(?=(?:jpe?g|png)(?:[?#]|$))/i', '&#46;', $content);
        }
        $tags[] = '<meta property="' . $property . '" content="' . $content . '">';
    }

    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => $siteUrl . '/#organization',
        'name' => $siteName,
        'url' => $siteUrl . '/',
        'telephone' => '+7 (495) 287-92-68',
        'email' => 'call@usticom.ru',
        'address' => [
            '@type' => 'PostalAddress',
            'postalCode' => '127521',
            'addressLocality' => 'Москва',
            'streetAddress' => '12-й проезд Марьиной рощи, д. 8, стр. 2, офис 17',
        ],
        'sameAs' => [
            'https://t.me/Usticom',
            'https://vk.com/usticom',
            'https://www.youtube.com/channel/UCtkD3dhgy3SRy1g3eKw7zOg',
        ],
    ];
    $tags[] = '<script type="application/ld+json">'
        . json_encode($organization, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
        . '</script>';

    return implode("\n  ", $tags) . "\n  ";
});
