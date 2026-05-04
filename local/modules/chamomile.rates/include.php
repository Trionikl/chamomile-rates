<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

\Bitrix\Main\Loader::registerAutoLoadClasses(
    'chamomile.rates',
    [
        'Chamomile\Rates\Currency\CurrencyRateTable' => 'lib/Currency/CurrencyRateTable.php',
    ]
);
