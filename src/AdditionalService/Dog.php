<?php
namespace Alfa\Interview\AdditionalService;

use Alfa\Interview\Interface\AdditionalService;

final class Dog implements AdditionalService
{
    public function getPrice(): int
    {
        return 50;
    }
}
