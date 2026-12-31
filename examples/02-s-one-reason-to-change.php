<?php

// bad: prices, HTML and mail in one class
class Order
{
    public function total(): int { }
    public function toHtml(): string { }
    public function sendEmail(): void { }
}
