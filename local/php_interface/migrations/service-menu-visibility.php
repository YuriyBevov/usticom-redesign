<?php
// php -d short_open_tag=1 local/php_interface/migrations/service-menu-visibility.php [--apply]
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 3);
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (!\Bitrix\Main\Loader::includeModule('iblock')) {
    throw new RuntimeException('Модуль инфоблоков недоступен');
}
$iblock = CIBlock::GetList([], ['ID' => 5, 'CHECK_PERMISSIONS' => 'N'])->Fetch();
if (!$iblock || $iblock['IBLOCK_TYPE_ID'] !== 'usticom_site_content' || $iblock['NAME'] !== 'Услуги') {
    throw new RuntimeException('Проверьте инфоблок «Услуги» №5');
}

$code = 'HIDE_SERVICE_IN_TOP_MENU';
$definition = [
    'IBLOCK_ID' => 5,
    'CODE' => $code,
    'NAME' => 'Скрывать услугу в выпадающем меню',
    'ACTIVE' => 'Y',
    'SORT' => 500,
    'PROPERTY_TYPE' => 'L',
    'LIST_TYPE' => 'C',
    'MULTIPLE' => 'N',
    'IS_REQUIRED' => 'N',
];
$yes = ['VALUE' => 'Да', 'XML_ID' => 'Y', 'DEF' => 'N', 'SORT' => 500];
$properties = CIBlockProperty::GetList([], ['IBLOCK_ID' => 5, 'CODE' => $code]);
$property = $properties->Fetch();
if ($property && ($properties->Fetch() || $property['CODE'] !== $code || $property['PROPERTY_TYPE'] !== 'L'
    || $property['LIST_TYPE'] !== 'C' || $property['MULTIPLE'] !== 'N' || $property['ACTIVE'] !== 'Y'
    || $property['IS_REQUIRED'] !== 'N' || $property['NAME'] !== $definition['NAME'])
) {
    throw new RuntimeException("Проверьте настройки свойства $code");
}

if ($property) {
    $variants = CIBlockPropertyEnum::GetList([], ['PROPERTY_ID' => (int)$property['ID']]);
    $variant = $variants->Fetch();
    if ($variant && ($variants->Fetch() || $variant['XML_ID'] !== 'Y' || $variant['VALUE'] !== 'Да' || $variant['DEF'] !== 'N')) {
        throw new RuntimeException("Проверьте варианты свойства $code");
    }
    if ($variant) {
        echo "$code уже настроено.\n";
        return;
    }
}

if (!in_array('--apply', $argv, true)) {
    echo "Будет настроено свойство $code. Для записи добавьте --apply.\n";
    return;
}

if ($property) {
    if (!(new CIBlockPropertyEnum())->Add($yes + ['PROPERTY_ID' => (int)$property['ID']])) {
        throw new RuntimeException("Не удалось добавить вариант «Да» для $code");
    }
} else {
    $editor = new CIBlockProperty();
    if (!$editor->Add($definition + ['VALUES' => [$yes]])) {
        throw new RuntimeException($editor->LAST_ERROR);
    }
}
CIBlock::clearIblockTagCache(5);
echo "Свойство $code настроено.\n";
