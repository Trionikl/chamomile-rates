<?php
namespace Chamomile\Rates\Currency;

use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\Entity\StringField;
use Bitrix\Main\Entity\DatetimeField;
use Bitrix\Main\Entity\FloatField;

class CurrencyRateTable extends DataManager
{
    public static function getTableName()
    {
        return 'b_chamomile_rates';
    }

    public static function getMap()
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new StringField('CODE', [
                'size' => 3,
                'required' => true,
            ]),
            new DatetimeField('DATE', [
                'required' => true,
            ]),
            new FloatField('COURSE', [
                'required' => true,
            ]),
        ];
    }
}