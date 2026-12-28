<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 3: Polymorphism

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() .
        "\nAmount: GHS " . number_format($amount, 2) .
        "\nFee: GHS " . number_format($fee, 2) .
        "\nTotal: GHS " . number_format($total, 2);
}