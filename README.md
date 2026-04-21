# Library Management System

A simple Laravel-based Library Management System to manage a collection of books.

## Features

- **Book Management (CRUD):**
    - List all books.
    - Add new books with details (Title, Author, Published Year, Genre).
    - View specific book details.
    - Edit existing book information.
    - Delete books from the system.
- **Responsive UI:** Built with basic Blade templates.
- **About Page:** General information about the system.

## Requirements

- PHP ^8.0.2
- Composer
- SQLite (or any other database supported by Laravel)
- Node.js & NPM (for frontend assets)

## Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd library-management-system
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install and compile frontend assets:**
   ```bash
   npm install
   npm run build
   ```

4. **Setup environment file:**
   ```bash
   cp .env.example .env
   ```
   *Note: Ensure your database configuration is set in `.env`.*

5. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

## Testing

To run the application tests, use the following command:
```bash
php artisan test
```

## Usage

1. **Start the development server:**
   ```bash
   php artisan serve
   ```
2. Open your browser and navigate to `http://localhost:8000`.
3. You will be redirected to the books index page where you can start managing your library.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
