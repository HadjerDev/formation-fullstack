# Composer and dependency injection practice

This exercise builds on the PHP object-oriented examples and introduces a more maintainable structure using Composer, namespaces and PSR-4 autoloading.

## Concepts

- Composer autoloading: the `PhotoStudio\` namespace maps to `src/`.
- Contracts: `PaymentMethod` defines a shared payment interface.
- Implementations: cash, card and bank transfer payment methods.
- Services: `BookingService` receives a payment method through constructor injection.
- Design: dependency inversion and the open/closed principle allow payment implementations to change without changing the booking service.

## Run locally

From the repository root, with PHP and Composer installed:

```bash
cd composer-practice
composer install
php index.php
```

The entry point demonstrates simulated payment operations and bookings. No real payments are processed.

This exercise focuses on software design and organization before applying the same concepts in Laravel's service container.
