<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class ChamomileRatesCurrencyListComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $this->arParams['FILTER_ENABLE'] = $this->arParams['FILTER_ENABLE'] ?? true;
        $this->arParams['COLUMNS'] = $this->arParams['COLUMNS'] ?? ['CODE', 'DATE', 'COURSE'];
        $this->arParams['PAGE_SIZE'] = (int)($this->arParams['PAGE_SIZE'] ?? 20);

        // Получаем данные
        $this->arResult = $this->getResult();

        $this->includeComponentTemplate();
    }

    protected function getResult()
    {
        $result = [
            'ITEMS' => [],
            'NAV_OBJECT' => null,
            'FILTER' => [
                'DATE_FROM' => $this->request->get('filter_date_from') ?: null,
                'DATE_TO' => $this->request->get('filter_date_to') ?: null,
                'COURSE_FROM' => $this->request->get('filter_course_from') ?? '',
                'COURSE_TO' => $this->request->get('filter_course_to') ?? '',
                'CODE' => $this->request->get('filter_code') ?? '',
            ],
        ];

        $this->fetchItems($result);
        return $result;
    }

    private function fetchItems(&$result)
    {
        if (!\Bitrix\Main\Loader::includeModule('chamomile.rates')) {
            return;
        }

        // === 1. Создаём объект навигации ===
        $nav = new \Bitrix\Main\UI\PageNavigation('chamomile-rates-list');
        $nav
            ->allowAllRecords(false)
            ->setPageSize($this->arParams['PAGE_SIZE'])
            ->initFromUri();

        $filter = $this->buildFilter($result['FILTER']);

        // === 2. Запрос с подсчётом общего количества ===
        $rsData = \Chamomile\Rates\Currency\CurrencyRateTable::getList([
            'filter' => $filter,
            'select' => $this->arParams['COLUMNS'],
            'order' => ['DATE' => 'DESC', 'CODE' => 'ASC'],
            'limit' => $nav->getLimit(),
            'offset' => $nav->getOffset(),
            'count_total' => true, // ← ВАЖНО: считаем общее количество
        ]);

        $result['ITEMS'] = $rsData->fetchAll();

        // ✅ Правильный метод — getCount()
        $totalCount = $rsData->getCount();
        $nav->setRecordCount($totalCount);

        $result['NAV_OBJECT'] = $nav;
    }

    private function buildFilter(array $filter): array
    {
        $result = [];

        // Дата от
        $dateFrom = $filter['DATE_FROM'];
        if ($dateFrom !== null && $dateFrom !== '') {
            try {
                $result['>=DATE'] = new \Bitrix\Main\Type\DateTime(
                    trim($dateFrom) . ' 00:00:00',
                    'Y-m-d H:i:s'
                );
            } catch (\Exception $e) {}
        }

        // Дата до — берём следующий день 00:00:00 и используем строгий оператор <
        $dateTo = $filter['DATE_TO'];
        if ($dateTo !== null && $dateTo !== '') {
            try {
                $tz = new \DateTimeZone(\Bitrix\Main\Context::getCurrent()->getCulture()->getTimeZone() ?: date_default_timezone_get());
                $phpDate = new \DateTime(trim($dateTo) . ' 00:00:00', $tz);
                $phpDate->modify('+1 day');
                $result['<DATE'] = \Bitrix\Main\Type\DateTime::createFromPhp($phpDate);
            } catch (\Exception $e) {}
        }

        // Курс от
        $courseFrom = trim($filter['COURSE_FROM'] ?? '');
        if ($courseFrom !== '' && is_numeric($courseFrom)) {
            $result['>=COURSE'] = (float)$courseFrom;
        }

        // Курс до
        $courseTo = trim($filter['COURSE_TO'] ?? '');
        if ($courseTo !== '' && is_numeric($courseTo)) {
            $result['<=COURSE'] = (float)$courseTo;
        }

        // Код валюты
        $code = trim($filter['CODE'] ?? '');
        if ($code !== '') {
            $result['=CODE'] = $code;
        }

        return $result;
    }
}
