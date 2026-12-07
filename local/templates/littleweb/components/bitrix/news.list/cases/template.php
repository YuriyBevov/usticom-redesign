<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

$this->setFrameMode(true);
?>

<section class="section cases-slider-section <?= $arParams["SECTION_CLASS"] ?? '' ?>">
	<div class="container">
		<? $APPLICATION->IncludeFile(
			SITE_TEMPLATE_PATH . '/include/section-header.php',
			array(
				"EYEBROW_TEXT" => $arParams["EYEBROW_TEXT"] ?? '',
				"TITLE" => $arResult["NAME"],
				"HEADING_TAG" => "span",
				"USE_SWIPER_NAVIGATION" => $arParams["USE_SWIPER_NAVIGATION"] ??  "N"
			),
			array('MODE' => 'html', 'NAME' => 'шапку раздела', 'SHOW_BORDER' => false)
		); ?>

		<div class="swiper base-slider">
			<div class="swiper-wrapper">
				<? foreach ($arResult["ITEMS"] as $index => $arItem):
					$this->AddEditAction($arItem["ID"], $arItem["EDIT_LINK"], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
					$this->AddDeleteAction($arItem["ID"], $arItem["DELETE_LINK"], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage("CT_BNL_ELEMENT_DELETE_CONFIRM"),));

					$image = $arItem["PREVIEW_PICTURE"] ? $arItem["PREVIEW_PICTURE"] : $arItem["DETAIL_PICTURE"];
					$alt = $image["ALT"] ? $image["ALT"] : $image["NAME"];
				?>
					<div class="swiper-slide" id="<?= $this->GetEditAreaId($arItem["ID"]) ?>">
						<div class="case-card">
							<div class="case-card__eyebrow"><?= $arItem["PROPERTIES"]["TAG"]["VALUE"] ?></div>
							<span class="case-card__title"><?= $arItem["NAME"] ?></span>
							<p class="case-card__preview-text"><?= $arItem["PREVIEW_TEXT"] ?></p>

							<div class="case-card__footer btn-row">
								<a href="<?= htmlspecialcharsbx($arItem["DETAIL_PAGE_URL"]) ?>" class="main-btn main-btn--outlined main-btn--size-sm">Читать полностью</a>
								<button type="button" class="main-btn main-btn--size-sm case-card__consultation-btn" data-form-id="2" data-form-theme="<?= htmlspecialcharsbx('Получить консультацию по кейсу: ' . html_entity_decode(strip_tags($arItem['NAME']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?>">Получить консультацию</button>
							</div>
						</div>
					</div>
				<? endforeach; ?>
			</div>

			<? if ($arParams["USE_SWIPER_PAGINATION"] === "Y"): ?>
				<div class="swiper-pagination"></div>
			<? endif; ?>
		</div>

	</div>
</section>
