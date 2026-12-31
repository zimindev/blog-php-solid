<?php
interface PaymentGateway { public function charge(int $cents): bool; }
interface Notifier { public function notify(string $text): void; }

final class Checkout
{
    public function __construct(private PaymentGateway $gateway, private Notifier $notifier) {}

    public function pay(int $cents): bool
    {
        $ok = $this->gateway->charge($cents);
        $this->notifier->notify($ok ? 'Paid ' . $cents / 100 : 'The payment did not go through');

        return $ok;
    }
}

// fakes: no internet, no money
final class FakeGateway implements PaymentGateway
{
    public function __construct(private int $balance) {}

    public function charge(int $cents): bool
    {
        if ($cents > $this->balance) return false;
        $this->balance -= $cents;
        return true;
    }
}
final class Memory implements Notifier
{
    public array $messages = [];
    public function notify(string $text): void { $this->messages[] = $text; }
}

$checkout = new Checkout(new FakeGateway(balance: 30000), $notes = new Memory());
$checkout->pay(24050);
$checkout->pay(24050);

print_r($notes->messages);
