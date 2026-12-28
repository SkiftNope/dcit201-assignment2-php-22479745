<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 3: Polymorphism

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}