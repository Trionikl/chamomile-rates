<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
use Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);
?>

<div class="chamomile-rates-list">
    <table class="chamomile-rates-table">
        <thead>
            <tr>
                <?php foreach ($arParams['COLUMNS'] as $column): ?>
                <th><?= Loc::getMessage('CHAMOMILE_RATES_COLUMN_' . strtoupper($column)) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($arResult['ITEMS'])): ?>
            <tr>
                <td colspan="<?= count($arParams['COLUMNS']) ?>">
                    <?= Loc::getMessage('CHAMOMILE_RATES_NO_ITEMS') ?>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($arResult['ITEMS'] as $item): ?>
            <tr>
                <?php foreach ($arParams['COLUMNS'] as $column): ?>
                <td>
                    <?php if ($column === 'DATE' && $item[$column] instanceof \Bitrix\Main\Type\DateTime): ?>
                    <?= $item[$column]->format('d.m.Y') ?>
                    <?php elseif ($column === 'COURSE'): ?>
                    <?= number_format($item[$column], 4) ?>
                    <?php else: ?>
                    <?= htmlspecialcharsbx($item[$column]) ?>
                    <?php endif; ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($arResult['NAV_OBJECT'])): ?>
    <?php $APPLICATION->IncludeComponent(
            'bitrix:main.pagenavigation',
            '.default',
            [
                'NAV_OBJECT' => $arResult['NAV_OBJECT'],
                'SEF_MODE' => 'N',
            ],
            false
        ); ?>
    <?php endif; ?>
</div>