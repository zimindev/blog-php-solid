<?php

// bad
class Checkout
{
    public function pay(): void
    {
        $bank = new PrivatBankClient('secret-key');    // forever
    }
}
