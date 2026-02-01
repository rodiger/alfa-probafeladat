<?php
namespace Alfa\Interview\InsuranceType;

use Alfa\Interview\Interface\InsuranceType;

final class Casco implements InsuranceType
{
    public function getCode(): string
    {
        return 'casco';
    }
}
