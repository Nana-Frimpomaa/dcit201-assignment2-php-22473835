<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01;

    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException("Mobile money number must be 10 digits starting with 0, got '$phone'.");
        }
    }

    public function getName(): string
    {
        $masked = substr($this->phone, 0, 3) . '****' . substr($this->phone, 7);
        return "Mobile Money ({$this->network->value}, $masked)";
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}
