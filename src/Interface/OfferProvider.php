<?php
namespace Alfa\Interview\Interface;

interface OfferProvider
{
    public function getBasePrice(InsuranceType $type): int;
}
