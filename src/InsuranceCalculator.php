<?php
namespace Alfa\Interview;

use Alfa\Interview\Interface\AdditionalService;
use Alfa\Interview\Interface\InsuranceType;
use Alfa\Interview\Interface\OfferProvider;

class InsuranceCalculator
{
    public function __construct(
        private readonly InsuranceType $insuranceType,
        private readonly array $additionals,
        private readonly OfferProvider $offerProvider
    ) {
    }

    public function calculate(): int
    {
        $total = $this->offerProvider->getBasePrice($this->insuranceType);

        foreach ($this->additionals as $extra) {
            $total += $extra->getPrice();
        }

        return $total;
    }
}