<?php
namespace Alfa\Interview\AdditionalService;

use Alfa\Interview\Interface\AdditionalService;

final class Travel implements AdditionalService
{
    public function getPrice(): int
    {
        return 100;
    }
}
