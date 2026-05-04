<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class chamomile_rates extends CModule
{
    public $MODULE_NAME;
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;
    public $MODULE_SORT = 100;
    public $MODULE_GROUP_OPTIONS = '';
    public $MODULE_DELETE = '';

    public function __construct()
    {
        $arModuleVersion = include(__DIR__ . '/version.php');

        if (isset($arModuleVersion['VERSION'])) {
            $this->MODULE_VERSION = $arModuleVersion['VERSION'];
            $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? null;
        }

        $this->MODULE_ID = 'chamomile.rates';
        $this->MODULE_NAME = Loc::getMessage('CHAMOMILE_RATES_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CHAMOMILE_RATES_MODULE_DESC');
        $this->PARTNER_NAME = 'Chamomile Studio';
        $this->PARTNER_URI = 'https://example.com';
    }

    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);
        \Bitrix\Main\Loader::includeModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallFiles();
        return true;
    }

    public function DoUninstall()
    {
        global $INSTALLER;
        $savedata = isset($_REQUEST['savedata']) && $_REQUEST['savedata'] === 'Y';
        if (!$savedata) {
            $this->UninstallDB();
        }
        $this->UninstallFiles();
        UnRegisterModule('chamomile.rates');
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__ . '/components/',
            $_SERVER['DOCUMENT_ROOT'] . '/local/components/',
            true,
            true
        );
        return true;
    }

    public function UninstallFiles()
    {
        \DeleteDirFilesEx('/local/components/chamomile.rates/');
        return true;
    }

    public function InstallDB()
    {
        \Bitrix\Main\Loader::includeModule($this->MODULE_ID);
        \Chamomile\Rates\Currency\CurrencyRateTable::getEntity()->createDbTable();

        $connection = \Bitrix\Main\Application::getConnection();
        $tableName = \Chamomile\Rates\Currency\CurrencyRateTable::getTableName();

        $connection->createIndex(
            $tableName,
            'IDX_CHAMOMILE_RATES_CODE_DATE',
            ['CODE', 'DATE']
        );

        $this->installSampleData();

        return true;
    }

    private function installSampleData()
    {
        $sampleData = [
            [
                'CODE' => 'USD',
                'DATE' => new \Bitrix\Main\Type\DateTime('2026-04-01 00:00:00', 'Y-m-d H:i:s'),
                'COURSE' => 92.50,
            ],
            [
                'CODE' => 'USD',
                'DATE' => new \Bitrix\Main\Type\DateTime('2026-04-02 00:00:00', 'Y-m-d H:i:s'),
                'COURSE' => 92.70,
            ],
            [
                'CODE' => 'EUR',
                'DATE' => new \Bitrix\Main\Type\DateTime('2026-04-01 00:00:00', 'Y-m-d H:i:s'),
                'COURSE' => 100.20,
            ],
        ];

        // Генерируем 50 случайных записей курсов валют
        $currencies = ['USD', 'EUR', 'GBP', 'RUB', 'CNY', 'JPY'];

        // Создаём битриксовые даты
        $bitrixStart = new \Bitrix\Main\Type\DateTime('2026-04-01 00:00:00', 'Y-m-d H:i:s');
        $bitrixEnd = new \Bitrix\Main\Type\DateTime('2026-05-30 23:59:59', 'Y-m-d H:i:s');

        // Конвертируем в нативные \DateTime для DatePeriod
        $startDate = (new \DateTime())->setTimestamp($bitrixStart->getTimestamp());
        $endDate = (new \DateTime())->setTimestamp($bitrixEnd->getTimestamp());

        $interval = new \DateInterval('P1D');
        $dateRange = new \DatePeriod($startDate, $interval, $endDate);

        foreach ($dateRange as $date) {
            if (count($sampleData) >= 50) {
                break;
            }

            // Случайная валюта
            $code = $currencies[array_rand($currencies)];

            // Случайный курс с небольшим отклонением
            $baseRates = [
                'USD' => 92.50,
                'EUR' => 100.20,
                'GBP' => 117.50,
                'RUB' => 1.05,
                'CNY' => 12.80,
                'JPY' => 0.62,
            ];

            $baseRate = $baseRates[$code];
            $course = $baseRate + (mt_rand(-50, 50) / 100); // ±0.50 отклонение

            // Для добавления в ORM снова используем битриксовый DateTime
            $sampleData[] = [
                'CODE' => $code,
                'DATE' => new \Bitrix\Main\Type\DateTime(
                    $date->format('Y-m-d H:i:s'),
                    'Y-m-d H:i:s'
                ),
                'COURSE' => round($course, 4),
            ];
        }

        foreach ($sampleData as $data) {
            $result = \Chamomile\Rates\Currency\CurrencyRateTable::add($data);
            if (!$result->isSuccess()) {
                // Ошибки игнорируются, чтобы не прервать установку
            }
        }
    }

    public function UninstallDB()
    {
        \Bitrix\Main\Loader::includeModule($this->MODULE_ID);
        $entity = \Chamomile\Rates\Currency\CurrencyRateTable::getEntity();
        $connection = $entity->getConnection();
        $tableName = $entity->getDBTableName();

        if ($connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }
        return true;
    }
}