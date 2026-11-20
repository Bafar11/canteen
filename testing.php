<?php

use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase
{
    public function testOrderTotal(): void
    {
        $price = 20.00;
        $quantity = 3;

        $total = $price * $quantity;

        $this->assertEquals(60.00, $total);
    }

    <button type="button"
        id="welcomeBtn"
        class="btn btn-primary">
    Welcome Message
</button>
}