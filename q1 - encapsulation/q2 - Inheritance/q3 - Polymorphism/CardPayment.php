<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 3
declare(strict_types=1);

require_once __DIR__ . "/PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
