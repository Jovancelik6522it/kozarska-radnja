<?php

namespace Tests\Unit;

use App\Services\OrderPriceCalculator;
use PHPUnit\Framework\TestCase;

class OrderPriceCalculatorTest extends TestCase
{
    // novčanik 20 x 10 cm, koeficijent 2.5: 5 dm2 i 3.100 RSD
    public function test_racuna_potrosnju_i_cenu_novcanika()
    {
        $calculator = new OrderPriceCalculator();

        $consumption = $calculator->consumption(20, 10, 2.5);

        $this->assertEquals(5, $consumption);
        $this->assertEquals(3100, $calculator->price(2500, $consumption, 120));
    }

    // ako nema dovoljno kože, porudžbina ne sme da prođe
    public function test_prijavljuje_kada_nema_dovoljno_koze()
    {
        $calculator = new OrderPriceCalculator();

        $this->assertTrue($calculator->hasEnoughStock(10, 5));
        $this->assertFalse($calculator->hasEnoughStock(4, 5));
    }
}
