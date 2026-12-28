<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 3: Polymorphism

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        $lastFourDigits = substr($this->cardNumber, -4);

        return "Card Payment ending in " . $lastFourDigits;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}