<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private const FLAT_FEE = 3.50;

    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}
