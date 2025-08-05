<?php
/**
 * @var array $arResult
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$this->SetViewTarget("sidebar", $arResult['SORT']);
?>
<div class="b24-app-block b24-app-mobile">
    <div class="b24-app-block-header">Погода в Москве</div>
    <div class="b24-app-block-content weather-body">
        <div class="weather-image">
            <img src="<?= $arResult['ICON'] ?>" alt="">
        </div>
        <div class="weather-temperature">
            <p><?= $arResult['TEMPERATURE'] ?>°C </p>
        </div>
        <div class="weather-condition">
            <p><?= $arResult['CONDITION'] ?></p>
        </div>


    </div>
</div>
