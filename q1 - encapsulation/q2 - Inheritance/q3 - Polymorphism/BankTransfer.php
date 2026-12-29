<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
