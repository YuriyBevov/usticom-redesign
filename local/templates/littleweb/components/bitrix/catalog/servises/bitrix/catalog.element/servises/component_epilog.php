<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

includeComponentAssets("catalog/servises");
$APPLICATION->SetPageProperty('og_image', $arResult['OG_IMAGE'] ?? '');
