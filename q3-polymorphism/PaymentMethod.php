<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
