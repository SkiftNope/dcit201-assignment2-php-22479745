<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 3: Polymorphism

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (strlen($phone) != 10 || $phone[0] != '0' || !ctype_digit($phone)) {
            throw new InvalidArgumentException("Invalid phone number");
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}