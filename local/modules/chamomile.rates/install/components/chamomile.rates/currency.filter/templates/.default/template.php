<form method="GET" action="">
    <input type="hidden" name="component" value="chamomile.rates:currency.list">

    <div class="chamomile-rates-filter">
        <label>
            Дата от:
            <input type="date" name="filter_date_from"
                value="<?= htmlspecialcharsbx($arResult['FILTER']['DATE_FROM']) ?>">
        </label>

        <label>
            Дата до:
            <input type="date" name="filter_date_to" value="<?= htmlspecialcharsbx($arResult['FILTER']['DATE_TO']) ?>">
        </label>
        <hr>
        <label>
            Курс от:
            <input type="number" step="0.0001" name="filter_course_from"
                value="<?= htmlspecialcharsbx($arResult['FILTER']['COURSE_FROM']) ?>">
        </label>

        <label>
            Курс до:
            <input type="number" step="0.0001" name="filter_course_to"
                value="<?= htmlspecialcharsbx($arResult['FILTER']['COURSE_TO']) ?>">
        </label>
        <hr>
        <label>
            Код валюты:
            <select name="filter_code">
                <option value="" <?= ($arResult['FILTER']['CODE'] == '' ? 'selected' : '') ?>>Все</option>
                <option value="USD" <?= ($arResult['FILTER']['CODE'] == 'USD' ? 'selected' : '') ?>>USD</option>
                <option value="EUR" <?= ($arResult['FILTER']['CODE'] == 'EUR' ? 'selected' : '') ?>>EUR</option>
            </select>
        </label>
        <hr>
        <button type="submit">Применить</button>
    </div>
</form>