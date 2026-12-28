<?php

declare(strict_types=1);

// Name: Nana Efua Frimpomaa | Student ID: 22473835 | Question 2: Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = self::checkDate($expiryDate);
    }

    private static function checkDate(string $date): string
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Date must be a real date in Y-m-d format, got '$date'.");
        }
        return $date;
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < self::checkDate($today);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
