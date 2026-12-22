<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

includeComponentAssets('news.detail/news-detail');
$APPLICATION->SetPageProperty('og_image', $arResult['OG_IMAGE'] ?? '');
$APPLICATION->SetPageProperty('og_type', 'article');
