<?php
require_once __DIR__ . '/vendor/autoload.php';
use Alfa\Interview\Interface\OfferProvider;
use Alfa\Interview\InsuranceCalculator;
use Alfa\Interview\Provider\MapOfferProvider;
use Alfa\Interview\InsuranceType\Flat;
use Alfa\Interview\AdditionalService\Dog;
use Alfa\Interview\AdditionalService\Travel;

$provider = new MapOfferProvider([
    'flat' => 100,
    'casco' => 200,
]);

$calculator = new InsuranceCalculator(
    new Flat(),
    [new Dog(), new Travel()],
    $provider
);

echo $calculator->calculate();