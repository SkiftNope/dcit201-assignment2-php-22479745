<?php
declare(strict_types=1);

// Name: Ralph Caesar Johnson Jnr.
// Student ID: 22479745
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}