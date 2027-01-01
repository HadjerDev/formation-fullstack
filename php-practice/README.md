# PHP and object-oriented programming practice

Incremental exercises to refresh modern PHP syntax and consolidate object-oriented software design before moving into Laravel.

## What is covered

| Exercise | Concept |
| --- | --- |
| `01-types.php` | PHP type declarations |
| `02-union-types.php` | Union types |
| `oop/Client.php` | Classes, objects and constructors |
| `oop/PhotoSession.php` and session subclasses | Abstract classes, inheritance and polymorphism |
| `oop/Booking.php` | Composition and booking behavior |
| `oop/PaymentMethod.php`, payment implementations and `PaymentService.php` | Interfaces, dependency injection and dependency inversion |

## Run the examples

From the repository root, using PHP CLI:

```bash
cd php-practice
php 01-types.php
php 02-union-types.php
cd oop
php test-client.php
php test-photo-session.php
php test-booking.php
php test-payment.php
```

The `test-*.php` files are standalone demonstration scripts, not a PHPUnit test suite. Booking and payment operations are illustrative; no actual payment is processed.

## Next step

The [Composer exercise](../composer-practice/) builds on these concepts by introducing namespaces, autoloading and a more structured service architecture.
