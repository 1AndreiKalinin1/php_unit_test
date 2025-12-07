<?php

namespace Myname\PhpunitTests;

use InvalidArgumentException;
use OutOfBoundsException;
use UnexpectedValueException;

class Cart
{
    /**
     * @var array<string, int>
     */
    private array $items = [];

    public function addItem(string $productId, int $quantity): void
    {
        if ($productId === '') {
            throw new InvalidArgumentException('Product id must be non-empty.');
        }

        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }

        $this->items[$productId] = ($this->items[$productId] ?? 0) + $quantity;
    }

    public function removeItem(string $productId): void
    {
        if (!array_key_exists($productId, $this->items)) {
            throw new OutOfBoundsException("Product {$productId} is not in the cart.");
        }

        unset($this->items[$productId]);
    }

   

    public function getTotalPrice(array $priceCatalog): float
    {
        $total = 0.0;

        foreach ($this->items as $productId => $quantity) {
            if (!array_key_exists($productId, $priceCatalog)) {
                throw new UnexpectedValueException("Missing price for product {$productId}.");
            }

            $price = $priceCatalog[$productId];
            if (!is_numeric($price) || $price < 0) {
                throw new UnexpectedValueException("Invalid price for product {$productId}.");
            }

            $total += $quantity * (float) $price;
        }

        return round($total, 2);
    }

    /**
     * Exposes current items for verification.
     *
     * @return array<string, int>
     */
    public function getItems(): array
    {
        return $this->items;
    }
}

