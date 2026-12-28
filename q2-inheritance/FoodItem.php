<?php
declare(strict_types=1);


require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Use a valid YYYY-MM-DD expiry date.');
        }
    }

    public function isExpired(string $today): bool
    {
        // A product is still valid on its expiry date.
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires ' . $this->expiryDate;
    }
}
