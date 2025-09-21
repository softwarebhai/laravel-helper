<?php

if(!function_exists('formatPriceBDT')){

    function formatPriceBDT($amount, $decimals = 2)
    {
        //Format the number with comma seperators
        $formatted = number_format((float)$amount, $decimals, '.',',');

        //Return with BDT currency symbol
        return '৳ '.$formatted;
    }
}