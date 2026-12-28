<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025;

    public function __construct(private string $cardNumber)
    {
        $this->cardNumber = str_replace(' ', '', $cardNumber);
        if (preg_match('/^\d{12,19}$/', $this->cardNumber) !== 1) {
            throw new InvalidArgumentException('Card number must be 12 to 19 digits.');
        }
    }

    public function getName(): string
    {
        return 'Card ending in ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}
