<?php
namespace Alfa\Interview\Tests;

use Alfa\Interview\Interface\AdditionalService;
use Alfa\Interview\Interface\InsuranceType;
use Alfa\Interview\Interface\OfferProvider;
use Alfa\Interview\InsuranceCalculator;
use PHPUnit\Framework\TestCase;

final class InsuranceCalculatorTest extends TestCase
{
    public function test_calculate_adds_base_price_and_all_additionals(): void
    {
        $type = $this->createStub(InsuranceType::class);
        $type->method('getCode')->willReturn('test');

        $provider = $this->createStub(OfferProvider::class);
        $provider->method('getBasePrice')->with($type)->willReturn(100);

        $add1 = $this->createStub(AdditionalService::class);
        $add1->method('getPrice')->willReturn(20);
        $add2 = $this->createStub(AdditionalService::class);
        $add2->method('getPrice')->willReturn(30);

        $calculator = new InsuranceCalculator($type, [$add1, $add2], $provider);

        $this->assertSame(150, $calculator->calculate());
    }

    public function test_calculate_with_no_additionals_returns_only_base(): void
    {
        $type = $this->createStub(InsuranceType::class);
        $provider = $this->createStub(OfferProvider::class);
        $provider->method('getBasePrice')->willReturn(200);

        $calculator = new InsuranceCalculator($type, [], $provider);

        $this->assertSame(200, $calculator->calculate());
    }
}
