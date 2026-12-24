<?php

namespace App\Services;

// Obračun potrošnje kože i cene (UC01)
class OrderPriceCalculator
{
    // potrošnja u dm2 = dužina x širina / 100 x koeficijent
    public function consumption(float $lengthCm, float $widthCm, float $factor): float
    {
        return $lengthCm * $widthCm / 100 * $factor;
    }

    // cena = osnovna cena + potrošnja x cena kože po dm2
    public function price(float $basePrice, float $consumption, float $pricePerDm2): float
    {
        return round($basePrice + $consumption * $pricePerDm2, 2);
    }

    public function hasEnoughStock(float $stockDm2, float $consumption): bool
    {
        return $consumption <= $stockDm2;
    }
}
