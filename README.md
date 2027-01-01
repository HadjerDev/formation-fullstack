# PhotoStudio Manager — Full Stack Development Portfolio

A hands-on PHP/Laravel portfolio documenting my professional development and the incremental implementation of a photography studio management application.

**Status:** Work in progress — booking management prototype implemented; the complete studio management application is planned.

## About me

I'm Hadjer Khadidja Rezkallah, a Montréal-based Backend & Full Stack Developer with a Master's degree in Software Engineering and over eight years of professional software development experience. I'm strengthening my modern PHP/Laravel skills through practical projects and structured learning.

- [LinkedIn](https://www.linkedin.com/in/rezkallah-hadjer-khadidja/)
- Open to remote development opportunities in Canada and hybrid roles in Montréal.

## Project: PhotoStudio Manager

The objective is to build a maintainable web application for photographers to manage clients, photography sessions, bookings, packages, payments and invoices. This repository currently contains the booking-management prototype and exercises that support its development.

### Implemented so far

| Area | What this repository demonstrates |
| --- | --- |
| PHP and OOP | Typed PHP, abstract classes, inheritance, polymorphism, interfaces and composition |
| Software design | SOLID principles, dependency inversion, dependency injection and service abstraction |
| Composer | PSR-4 autoloading, namespaces and project structure |
| Laravel | Service container, service providers, MVC, controllers, Blade views and routing |
| Booking CRUD | Listing, viewing, creating, editing and deleting bookings; confirmation and flash messages |
| Validation | Request validation and dedicated Form Request classes |
| Persistence | Eloquent models, migrations and CRUD operations |
| Git workflow | Feature branches, commits, pull requests and merges |
| Code quality | Laravel Pint and manual functional verification during development |

## Repository structure

| Directory | Purpose |
| --- | --- |
| [semaine-01-git](semaine-01-git/) | Git workflow and initial project exercises |
| [php-practice](php-practice/) | PHP fundamentals, object-oriented design and payment abstractions |
| [composer-practice](composer-practice/) | Composer/PSR-4 and dependency injection practice |
| [laravel-practice](laravel-practice/) | Laravel booking application and backend development exercises |

## Technologies

PHP, Laravel 13, Composer, Eloquent ORM, SQL, Blade, Git and GitHub. The Laravel starter includes React, TypeScript and Inertia; the frontend implementation remains a future milestone. The current example environment uses SQLite; MySQL is a target database for continued development.

## Run the Laravel prototype locally

Requirements: a PHP version compatible with the locked dependencies, Composer, Node.js and npm, plus SQLite support in PHP. Use a fresh local checkout for the setup below.

```bash
git clone https://github.com/HadjerDev/formation-fullstack.git
cd formation-fullstack/laravel-practice
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
composer setup
composer dev
```

Open the local development URL displayed by Laravel and navigate to `/bookings` to explore the booking interface. Do not commit the generated `.env` file or real database credentials.

The project also provides `composer lint:check` and `composer test` scripts. The automated test suite will be expanded as the application matures; no production-readiness or complete test coverage is claimed.

## Roadmap

- Complete functional booking management and refine data relationships.
- Implement client, session, package and invoice features.
- Build REST APIs and a modern React frontend.
- Add meaningful automated tests, Docker and CI/CD.
- Publish screenshots and a documented demonstration once the project is ready.

## Development approach

This repository is intentionally incremental. I use feature branches, small commits and pull requests to document changes and consolidate professional development practices.

Training started November 30, 2026. This is a continuing professional development portfolio, not a finished commercial application.
