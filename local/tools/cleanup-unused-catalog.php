<?php
// php -d short_open_tag=1 local/tools/cleanup-unused-catalog.php [--apply --backup=/path/to/backup]
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$options = getopt('', ['apply', 'backup:']);
$apply = isset($options['apply']);
$root = dirname(__DIR__, 2);
$_SERVER['DOCUMENT_ROOT'] = $root;
$_SERVER['HTTP_HOST'] = 'localhost';
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
require $root . '/bitrix/modules/main/include/prolog_before.php';

$connection = \Bitrix\Main\Application::getConnection();
if ($connection->getDatabase() !== 'usticom_local' || $connection->getHost() !== 'localhost') {
    throw new RuntimeException('Очистка предназначена для локальной базы usticom_local на localhost');
}
if (!\Bitrix\Main\Loader::includeModule('iblock')) {
    throw new RuntimeException('Модуль инфоблоков недоступен');
}

if ($apply) {
    $backup = realpath($options['backup'] ?? '');
    $marker = $backup && is_file($backup . '/complete.json')
        ? json_decode(file_get_contents($backup . '/complete.json'), true)
        : null;
    if (!$backup || $backup === $root || str_starts_with($backup, $root . '/')
        || ($marker['root'] ?? null) !== $root || empty($marker['database']) || empty($marker['content'])
        || !is_file($backup . '/database.sql.gz') || !is_file($backup . '/content.tar.gz')
    ) {
        throw new RuntimeException('Укажите завершённую резервную копию локального сайта с помощью --backup');
    }
}

$legacyBlocks = [
    12 => 'Почему именно «ЮСТИКОМ»?',
    13 => 'Отрасли',
    14 => 'Команда',
    16 => 'Главный слайдер',
    18 => 'Карточки цен',
    19 => 'Цены',
    21 => 'Таблицы цен',
    23 => 'Допы',
    27 => 'Блок с цитатами',
];
$legacyProperties = [
    5 => [
        92 => 'UNPROFIT',
        10 => 'SECTION_BLOCK_CONTENTS',
        28 => 'PRICE_CARDS',
        42 => 'MAIN_NAV_INCLUDED',
        49 => 'CALLBACK_BTN_TOP',
        50 => 'CALLBACK_BTN_BOTTOM',
        65 => 'HIDE_ON_TOP_MENU',
        66 => 'TOP_MENU_TITLE',
        86 => 'PROFIT_SECTION_TITLE',
        88 => 'PROFIT_TITLE',
        89 => 'UNPROFIT_TITLE',
        90 => 'PROFIT_TEXT',
        91 => 'UNPROFIT_TEXT',
        120 => 'COST_INTRO',
    ],
    6 => [11 => 'NEWS_AUTHOR', 12 => 'NEWS_NOTES', 23 => 'IMAGE_GALLERY', 51 => 'DOP'],
    7 => [21 => 'IMAGE_GALLERY'],
    9 => [22 => 'IMAGE_GALLERY'],
    22 => [67 => 'LINK'],
];
$legacyFields = [
    10 => ['IBLOCK_5_SECTION', 'UF_RELATED_SERVICES'],
    20 => ['IBLOCK_22_SECTION', 'UF_PRICE_SECTION_TEXT_BEFORE'],
    21 => ['IBLOCK_22_SECTION', 'UF_PRICE_SECTION_TEXT_AFTER'],
];

$blocksToDelete = [];
foreach ($legacyBlocks as $id => $name) {
    $block = CIBlock::GetList([], ['ID' => $id, 'CHECK_PERMISSIONS' => 'N'])->Fetch();
    if (!$block) {
        continue;
    }
    if ($block['NAME'] !== $name || $block['IBLOCK_TYPE_ID'] !== 'usticom_site_content') {
        throw new RuntimeException("Проверьте инфоблок №$id");
    }
    $blocksToDelete[$id] = $name;
}

$propertiesToDelete = [];
foreach ($legacyProperties as $blockId => $properties) {
    foreach ($properties as $id => $code) {
        $property = CIBlockProperty::GetByID($id)->Fetch();
        $byCode = CIBlockProperty::GetList([], ['IBLOCK_ID' => $blockId, 'CODE' => $code])->Fetch();
        if (!$property && !$byCode) {
            continue;
        }
        if (!$property || (int)$property['IBLOCK_ID'] !== $blockId || $property['CODE'] !== $code
            || (int)($byCode['ID'] ?? 0) !== $id
        ) {
            throw new RuntimeException("Проверьте свойство $code №$id");
        }
        $propertiesToDelete[$id] = $code;
    }
}

$fieldsToDelete = [];
foreach ($legacyFields as $id => [$entity, $code]) {
    $field = CUserTypeEntity::GetList([], ['ID' => $id])->Fetch();
    $byCode = CUserTypeEntity::GetList([], ['ENTITY_ID' => $entity, 'FIELD_NAME' => $code])->Fetch();
    if (!$field && !$byCode) {
        continue;
    }
    if (!$field || $field['ENTITY_ID'] !== $entity || $field['FIELD_NAME'] !== $code || (int)($byCode['ID'] ?? 0) !== $id) {
        throw new RuntimeException("Проверьте поле $code №$id");
    }
    $fieldsToDelete[$id] = $code;
}

$properties = CIBlockProperty::GetList([], []);
while ($property = $properties->Fetch()) {
    if (isset($blocksToDelete[(int)$property['IBLOCK_ID']]) || isset($propertiesToDelete[(int)$property['ID']])) {
        continue;
    }
    $subproperties = (array)($property['USER_TYPE_SETTINGS']['SUBPROPS'] ?? []);
    if (isset($blocksToDelete[(int)$property['LINK_IBLOCK_ID']])
        || array_intersect(array_keys($propertiesToDelete), $subproperties)
    ) {
        throw new RuntimeException('Обнаружена действующая привязка свойства ' . $property['CODE']);
    }
}

$fields = CUserTypeEntity::GetList([], []);
while ($field = $fields->Fetch()) {
    $targetId = (int)($field['SETTINGS']['IBLOCK_ID'] ?? 0);
    if (isset($blocksToDelete[$targetId]) && !isset($fieldsToDelete[(int)$field['ID']])) {
        throw new RuntimeException('Обнаружена действующая привязка поля ' . $field['FIELD_NAME']);
    }
}

$userFields = new CUserTypeEntity();
foreach ([
    ['свойство', $propertiesToDelete, [CIBlockProperty::class, 'Delete']],
    ['поле раздела', $fieldsToDelete, [$userFields, 'Delete']],
    ['инфоблок', $blocksToDelete, [CIBlock::class, 'Delete']],
] as [$label, $items, $delete]) {
    foreach ($items as $id => $name) {
        if ($apply && !$delete($id)) {
            $error = $APPLICATION->GetException();
            throw new RuntimeException($error ? $error->GetString() : "Ошибка удаления №$id «{$name}»");
        }
        echo $apply ? 'Удалено ' : 'Запланировано удаление: ', "$label №$id «{$name}»", PHP_EOL;
    }
}
printf("%s: свойств %d, полей разделов %d, инфоблоков %d.\n",
    $apply ? 'Удалено' : 'Предпросмотр', count($propertiesToDelete), count($fieldsToDelete), count($blocksToDelete));
