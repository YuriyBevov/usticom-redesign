<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

includeComponentAssets('news.list/news-grid');
$APPLICATION->SetPageProperty('og_image', (string)CFile::GetPath(CIBlock::GetArrayByID((int)$arParams['IBLOCK_ID'], 'PICTURE')));
