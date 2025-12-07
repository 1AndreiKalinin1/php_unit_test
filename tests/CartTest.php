<?php

declare(strict_types=1);

namespace Myname\PhpunitTests\Tests;

use InvalidArgumentException;
use Myname\PhpunitTests\Cart;
use OutOfBoundsException;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

class CartTest extends TestCase
{
    private Cart $cart;

    protected function setUp(): void
    {
        $this->cart = new Cart();
    }

    public function testAddItemStoresQuantity(): void
    {
        $this->cart->addItem('apple', 2);

        $items = $this->cart->getItems();
        $this->assertEquals(['apple' => 2], $items);
        $this->assertArrayHasKey('apple', $items);
        $this->assertSame(1, count($items));
    }

    public function testAddItemAccumulatesQuantities(): void
    {
        $this->cart->addItem('apple', 1);
        $this->cart->addItem('apple', 3);

        $items = $this->cart->getItems();
        $this->assertEquals(['apple' => 4], $items);
        $this->assertSame(4, $items['apple']);
        $this->assertCount(1, $items);
    }

    public function testAddItemRejectsInvalidQuantity(): void
    {
        $this->assertEmpty($this->cart->getItems());
        $this->expectException(InvalidArgumentException::class);

        $this->cart->addItem('apple', 0);
    }

    public function testRemoveItemDeletesExistingProduct(): void
    {
        $this->cart->addItem('apple', 1);
        $this->cart->removeItem('apple');

        $this->assertCount(0, $this->cart->getItems());
        $this->assertFalse(array_key_exists('apple', $this->cart->getItems()));
    }

    public function testRemoveItemThrowsWhenProductMissing(): void
    {
        $this->assertEmpty($this->cart->getItems());
        $this->expectException(OutOfBoundsException::class);

        $this->cart->removeItem('missing');
    }

    public function (): void
    {
        $this->cart->addItem('apple', 2);
        $this->cart->addItem('banana', 1);

        $catalog = ['apple' => 1.25, 'banana' => 2];

        $total = $this->cart->getTotalPrice($catalog);
        $this->assertEquals(4.5, $total);
        $this->assertTrue($total > 0);
        $this->assertSame(2, $this->cart->getItems()['apple']);
    }

    public function testGetTotalPriceThrowsWhenPriceMissing(): void
    {
        $this->cart->addItem('apple', 1);

        $this->assertArrayHasKey('apple', $this->cart->getItems());
        $this->expectException(UnexpectedValueException::class);

        $this->cart->getTotalPrice(['banana' => 1.5]);
    }
}

