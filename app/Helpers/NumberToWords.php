<?php

namespace App\Helpers;

use NumberFormatter;

class NumberToWords
{
    public static function transform($amount, $currency = 'Dinars Algériens', $subUnit = 'Centimes')
    {
        $amount = floatval($amount);
        $formatter = new NumberFormatter("fr", NumberFormatter::SPELLOUT);

        $whole = floor($amount);
        $fraction = round(($amount - $whole) * 100);

        $text = ucfirst($formatter->format($whole)) . ' ' . $currency;

        if ($fraction > 0) {
            $text .= ' et ' . $formatter->format($fraction) . ' ' . $subUnit;
        }

        return $text;
    }
}
