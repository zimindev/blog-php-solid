# SOLID in PHP: Five Principles in Plain Words 🧱

![SOLID in PHP: Five Principles in Plain Words](cover.png)

> SOLID principles explained with short PHP examples: before and after for each letter, how they help testing, and when to stop.

📖 Read on the blog: [blog.zimin.dev/php-solid-principles-simple-examples](https://blog.zimin.dev/php-solid-principles-simple-examples/)

▶️ Live demo: [zimindev.github.io/blog-php-solid](https://zimindev.github.io/blog-php-solid/)

Hi, friends! SOLID is asked about at every interview, and the definitions are hard to understand. Let's do without them: a bad example, a good example and what we have won. First, the result: a service that can be tested without a bank and without mail.

```php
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
```

## S: one reason to change

```php
// bad: prices, HTML and mail in one class
class Order
{
    public function total(): int { }
    public function toHtml(): string { }
    public function sendEmail(): void { }
}
```

The designer changes the letter, and the calculation of the price breaks. Split it: `Order` counts, `OrderView` shows, `OrderMailer` sends.

A test: describe the class in one sentence without the word "and".

## O: extend without rewriting

```php
// bad: each new export means editing this method
public function export(string $type): string
{
    if ($type === 'csv') { /* … */ }
    if ($type === 'json') { /* … */ }
}

// good: each new export means a new class
interface Exporter
{
    public function supports(string $type): bool;
    public function export(array $rows): string;
}
```

## L: a child must not deceive

If a function works with a parent, it must work with any child:

```php
class ReadOnlyFile extends File
{
    public function write(string $text): void
    {
        throw new LogicException('Not allowed');       // a surprise
    }
}
```

Everyone who was given a `File` expects that they can write to it. So `ReadOnlyFile` is not a kind of `File`. Make two interfaces: `Readable` and `Writable`.

## I: small interfaces

```php
// bad: a printer has to write an empty scan()
interface Machine
{
    public function print(): void;
    public function scan(): void;
    public function fax(): void;
}

// good
interface Printer { public function print(): void; }
interface Scanner { public function scan(): void; }

final class OfficeMachine implements Printer, Scanner { /* … */ }
```

## D: depend on a promise, not on a class

```php
// bad
class Checkout
{
    public function pay(): void
    {
        $bank = new PrivatBankClient('secret-key');    // forever
    }
}
```

A class that creates its own helpers cannot be tested and cannot be moved to another bank. Ask for an interface in the constructor, like in the demo. A container of a framework will pass the right class.

## How the letters are connected

Small classes (S, I) are easy to replace (L, D), and replaceable parts are easy to extend (O). In practice it is one idea: **a change in one place must not break another**.

## When to stop

```php
interface UserNameFormatterInterface { }
class UserNameFormatter implements UserNameFormatterInterface { }
class UserNameFormatterFactory { }
```

Three files for `$first . ' ' . $last` is not SOLID but fear. An interface is needed when there are two implementations or when one of them goes outside: to a bank, mail, a disk, the clock.

Start with simple code. If a class has grown to five hundred lines or a test needs half of the project, go through the five letters: one of them will tell what is wrong.

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs real PHP in the browser with [php-wasm](https://github.com/seanmorris/php-wasm). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-s-one-reason-to-change.php](examples/02-s-one-reason-to-change.php)
- [03-o-extend-without-rewriting.php](examples/03-o-extend-without-rewriting.php)
- [04-l-a-child-must-not-deceive.php](examples/04-l-a-child-must-not-deceive.php)
- [05-i-small-interfaces.php](examples/05-i-small-interfaces.php)
- [06-d-depend-on-a-promise-not-on-a-class.php](examples/06-d-depend-on-a-promise-not-on-a-class.php)
- [07-when-to-stop.php](examples/07-when-to-stop.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
