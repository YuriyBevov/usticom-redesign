<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$mobile = ($arParams['VIEW_MODE'] ?? '') === 'mobile';
$prefix = $mobile ? 'mobile-services' : 'desktop-services';
if (!$mobile) {
    $arResult = array_values(array_filter($arResult, static fn($section) => !empty($section['PARAMS']['SHOW_IN_DESKTOP_MENU'])));
}
$visibleSections = $mobile ? $arResult : array_slice($arResult, 0, 7);
$moreSections = $mobile ? [] : array_slice($arResult, 7);
$moreSelected = false;
foreach ($moreSections as $section) {
    if ($section['SELECTED']) $moreSelected = true;
}
?>
<nav class="nav <?= $mobile ? 'mobile-menu__services' : 'header__nav' ?>" aria-label="Услуги">
    <ul class="nav__list">
        <?php foreach ($visibleSections as $index => $section): ?>
            <?php
            $submenuId = $prefix . '-' . (int)$section['PARAMS']['SECTION_ID'];
            $children = $mobile ? $section['CHILDREN'] : array_values(array_filter(
                $section['CHILDREN'],
                static fn($child) => empty($child['PARAMS']['HIDE_IN_DESKTOP_MENU'])
            ));
            ?>
            <li class="nav__list-item<?= $section['SELECTED'] ? ' is-current' : '' ?><?= $children ? ' nav__list-item--parent' : '' ?>">
                <div class="nav__row">
                    <a class="nav__link" href="<?= htmlspecialcharsbx($section['LINK']) ?>"<?= $section['SELECTED'] ? ' aria-current="true"' : '' ?><?= !$mobile && $children ? ' aria-expanded="false" aria-controls="' . $submenuId . '"' : '' ?>><?= htmlspecialcharsbx($section['TEXT']) ?></a>
                    <?php if ($mobile && $children): ?>
                        <button class="nav__toggle" type="button" aria-label="<?= htmlspecialcharsbx('Услуги раздела «' . $section['TEXT'] . '»') ?>" aria-expanded="false" aria-controls="<?= $submenuId ?>">
                            <svg width="14" height="8" aria-hidden="true"><use href="<?= SITE_TEMPLATE_PATH ?>/_dist/sprite.svg#icon-chevron-down"></use></svg>
                        </button>
                    <?php endif; ?>
                </div>
                <?php if ($children): ?>
                    <div class="nav__dropdown" id="<?= $submenuId ?>"<?= $mobile ? ' hidden' : '' ?>>
                        <div class="nav__columns">
                            <?php $columns = $mobile ? [$children] : array_chunk($children, (int)ceil(count($children) / 4)); ?>
                            <?php foreach ($columns as $column): ?>
                                <ul class="nav__sublist">
                                    <?php foreach ($column as $child): ?>
                                        <li><a class="nav__sublink" href="<?= htmlspecialcharsbx($child['LINK']) ?>"<?= $child['SELECTED'] ? ' aria-current="page"' : '' ?>><?= htmlspecialcharsbx($child['TEXT']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endforeach; ?>
                        </div>
                        <?php if (!$mobile): ?>
                            <div class="nav__promotion">
                                <div><strong>Не знаете с чего начать? Мы поможем.</strong><span>Ответим за 15 мин.</span></div>
                                <a class="main-btn header__request" data-form-id="2" data-form-theme="Оставить заявку" data-header-request href="/local/ajax/popup_form.php?form_id=2">Оставить заявку</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        <?php if ($moreSections): ?>
            <li class="nav__list-item nav__list-item--parent nav__list-item--more<?= $moreSelected ? ' is-current' : '' ?>">
                <div class="nav__row">
                    <button class="nav__link nav__more-toggle" type="button" aria-expanded="false" aria-controls="desktop-services-more">Ещё...</button>
                </div>
                <div class="nav__dropdown nav__dropdown--more" id="desktop-services-more">
                    <ul class="nav__sublist">
                        <?php foreach ($moreSections as $section): ?>
                            <li><a class="nav__sublink" href="<?= htmlspecialcharsbx($section['LINK']) ?>"<?= $section['SELECTED'] ? ' aria-current="true"' : '' ?>><?= htmlspecialcharsbx($section['TEXT']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
        <?php endif; ?>
    </ul>
</nav>
