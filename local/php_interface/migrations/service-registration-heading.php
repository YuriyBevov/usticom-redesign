<?php
// php -d short_open_tag=1 local/php_interface/migrations/service-registration-heading.php [--apply]
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('NO_KEEP_STATISTIC', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (!\Bitrix\Main\Loader::includeModule('iblock')) {
    throw new RuntimeException('Модуль инфоблоков недоступен');
}

$iblockId = 5;
$elements = CIBlockElement::GetList(
    [],
    ['IBLOCK_ID' => $iblockId, '=CODE' => 'registraciya-ooo-pod-klyuch', 'CHECK_PERMISSIONS' => 'N'],
    false,
    false,
    ['ID', 'DETAIL_TEXT', 'DETAIL_TEXT_TYPE']
);
$element = $elements->Fetch();
if (!$element || $elements->Fetch() || $element['DETAIL_TEXT_TYPE'] !== 'html') {
    throw new RuntimeException('Проверьте HTML-описание услуги «Регистрация ООО под ключ» в инфоблоке №5');
}

$oldHeading = '<h2 class="lw-accent-title">Преимущества</h2>';
$newHeading = '<span class="lw-accent-title">Преимущества</span>';
$html = (string)$element['DETAIL_TEXT'];
$oldCount = substr_count($html, $oldHeading);
$newCount = substr_count($html, $newHeading);
if ($oldCount === 0 && $newCount === 1) {
    echo "Подпись «Преимущества» уже размечена тегом span.\n";
    return;
}
if ($oldCount !== 1 || $newCount !== 0) {
    throw new RuntimeException('Не удалось однозначно определить заголовок «Преимущества» в описании услуги');
}

if (!in_array('--apply', $argv, true)) {
    echo "Предпросмотр. Для замены тега заголовка в описании добавьте --apply.\n";
    return;
}

$editor = new CIBlockElement();
if (!$editor->Update((int)$element['ID'], ['DETAIL_TEXT' => str_replace($oldHeading, $newHeading, $html)])) {
    throw new RuntimeException($editor->LAST_ERROR);
}
echo "Тег подписи «Преимущества» обновлён.\n";
