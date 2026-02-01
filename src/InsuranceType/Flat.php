<?php
namespace Alfa\Interview\InsuranceType;

use Alfa\Interview\Interface\InsuranceType;

final class Flat implements InsuranceType
{
    public function getCode(): string
    {
        return 'flat';
    }
}
