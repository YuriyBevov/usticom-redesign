<?php
// php -d short_open_tag=1 local/php_interface/migrations/remove-legacy-service-profit.php [--apply]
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

$iblock = CIBlock::GetByID(5)->Fetch();
if (!$iblock || $iblock['IBLOCK_TYPE_ID'] !== 'usticom_site_content' || $iblock['NAME'] !== 'Услуги') {
    throw new RuntimeException('Проверьте инфоблок «Услуги» №5');
}

$expectedProperties = [
    'PROFIT' => ['PROPERTY_TYPE' => 'S', 'USER_TYPE' => 'simai_complex', 'MULTIPLE' => 'Y'],
    'PROFIT_SECTION_IMG' => ['PROPERTY_TYPE' => 'F'],
];
$propertiesToDelete = [];
foreach ($expectedProperties as $code => $expectedFields) {
    $properties = CIBlockProperty::GetList([], ['IBLOCK_ID' => 5, 'CODE' => $code]);
    $property = $properties->Fetch();
    if (!$property) {
        echo "Свойство $code уже отсутствует.\n";
        continue;
    }

    if ($properties->Fetch() || $property['CODE'] !== $code) {
        throw new RuntimeException("Не удалось однозначно определить свойство $code в инфоблоке «Услуги»");
    }
    foreach ($expectedFields as $field => $value) {
        if ($property[$field] !== $value) {
            throw new RuntimeException("Проверьте поле $field свойства $code в инфоблоке «Услуги»");
        }
    }
    $propertiesToDelete[$code] = (int)$property['ID'];
}
if (!$propertiesToDelete) {
    return;
}

$compoundProperties = CIBlockProperty::GetList([], ['IBLOCK_ID' => 5, 'USER_TYPE' => 'simai_complex']);
while ($compoundProperty = $compoundProperties->Fetch()) {
    $subproperties = (array)($compoundProperty['USER_TYPE_SETTINGS']['SUBPROPS'] ?? []);
    if (array_intersect($propertiesToDelete, $subproperties)) {
        throw new RuntimeException('Свойство используется в составном свойстве ' . $compoundProperty['CODE']);
    }
}

if (!in_array('--apply', $argv, true)) {
    echo "Будут удалены найденные свойства вместе с их значениями: " . implode(', ', array_keys($propertiesToDelete)) . ".\n";
    echo "Сохраните резервную копию базы и прикреплённых файлов перед запуском с --apply.\n";
    return;
}

foreach ($propertiesToDelete as $code => $propertyId) {
    if (!CIBlockProperty::Delete($propertyId)) {
        $exception = $APPLICATION->GetException();
        throw new RuntimeException($exception ? $exception->GetString() : "Не удалось удалить $code");
    }
    echo "Свойство $code удалено.\n";
}
