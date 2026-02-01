<?php
namespace Alfa\Interview\Provider;

use Alfa\Interview\Interface\InsuranceType;
use Alfa\Interview\Interface\OfferProvider;

final class MapOfferProvider implements OfferProvider
{
    private array $prices;

    public function __construct(array $prices)
    {
        $this->prices = $prices;
    }

    public function getBasePrice(InsuranceType $type): int
    {
        return $this->prices[$type->getCode()] ?? 0;
    }
}