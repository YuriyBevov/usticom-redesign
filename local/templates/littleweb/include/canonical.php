<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Подставляем адрес перед отложенным выводом ShowHead(), когда известны метаданные компонента и статус страницы.
$APPLICATION->AddBufferContent(static function () use ($APPLICATION): string {
    if (http_response_code() >= 300 || (defined('ERROR_404') && ERROR_404 === 'Y')) {
        return '';
    }

    $canonical = $APPLICATION->GetProperty('canonical');
    if ($canonical) {
        $APPLICATION->SetPageProperty('canonical', substr($canonical, 0, strcspn($canonical, '?#')));
        return '';
    }

    $url = $APPLICATION->GetPageProperty('canonical_path', $_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($url, PHP_URL_PATH) ?: '/';
    $path = preg_replace('~/index\.php$~', '/', $path);
    if (pathinfo($path, PATHINFO_EXTENSION) === '') {
        $path = rtrim($path, '/') . '/';
    }

    $APPLICATION->SetPageProperty('canonical', htmlspecialcharsbx('https://usticom.ru' . $path));

    return '';
});
