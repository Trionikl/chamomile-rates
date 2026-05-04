<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class ChamomileRatesCurrencyFilterComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        // Инициализируем параметры
        $this->arParams['DATE_FROM'] = $this->arParams['DATE_FROM'] ?? '';
        $this->arParams['DATE_TO'] = $this->arParams['DATE_TO'] ?? '';
        $this->arParams['COURSE_FROM'] = $this->arParams['COURSE_FROM'] ?? '';
        $this->arParams['COURSE_TO'] = $this->arParams['COURSE_TO'] ?? '';
        $this->arParams['CODE'] = $this->arParams['CODE'] ?? '';
        
        // Заполняем результат
        $this->arResult = [
            'FILTER' => [
                'DATE_FROM' => $this->arParams['DATE_FROM'],
                'DATE_TO' => $this->arParams['DATE_TO'],
                'COURSE_FROM' => $this->arParams['COURSE_FROM'],
                'COURSE_TO' => $this->arParams['COURSE_TO'],
                'CODE' => $this->arParams['CODE'],
            ],
        ];
        
        $this->includeComponentTemplate();
    }
}
