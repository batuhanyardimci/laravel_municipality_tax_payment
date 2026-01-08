# Municipality Tax Payment System

A comprehensive, high-standard tax search and payment system built with Laravel 11. This project is designed for citizens to search for their municipal tax debts and make secure online payments.

## Features

-   **Fast Debt Search:** Residents can search for their outstanding debts using their TR ID Number or Registration Number.
-   **Secure Online Payment:** Integrated with a mock payment gateway using database transactions to ensure data integrity.
-   **Service-Oriented Architecture:** Business logic is encapsulated within `DebtService` and `PaymentService`, keeping controllers thin and maintainable.
-   **Modern UI/UX:** Built with Tailwind CSS, featuring a professional, corporate, and responsive design.
-   **Digital Receipts:** Automatic generation of payment records and transaction IDs after successful payments.
-   **Clean Code Standards:** Developed with senior-level coding practices, following "Self-Documenting Code" principles without redundant comments.
-   **Automated Testing:** Core functionalities are verified via Laravel Feature Tests.

## Tech Stack

-   **Framework:** [Laravel 11.x](https://laravel.com)
-   **Styling:** [Tailwind CSS](https://tailwindcss.com)
-   **Database:** Structured with 4 core tables: `users`, `tax_types`, `debts`, and `payments`.
-   **Quality Assurance:** PHPUnit for automated feature testing.

4.  **Migrations & Seeding:**
    ```bash
    php artisan migrate --seed
    ```
    *This will create the tables and a test user (TR ID: 12345678901).*

5.  **Run the application:**
    ```bash
    php artisan serve
    ```

## Testing

Run the automated tests to verify the system logic:
```bash
php artisan test
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
