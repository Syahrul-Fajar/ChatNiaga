# ChatNiagaAI

ChatNiagaAI is a Laravel-based application. This guide will help you set up the project on your local machine.

## Prerequisites

Before you begin, ensure you have the following installed on your system:
- [PHP](https://www.php.net/) (refer to `composer.json` for version requirements)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & NPM
- [Git](https://git-scm.com/)
- A local server environment like [Laragon](https://laragon.org/) (recommended for Windows), XAMPP, or Docker.

## Installation Steps

Follow these steps to get the project up and running:

### 1. Clone the Repository

```bash
git clone https://github.com/Syahrul-Fajar/ChatNiaga.git
cd ChatNiaga
```

### 2. Install Dependencies

Install PHP dependencies using Composer:

```bash
composer install
```

Install JavaScript dependencies using NPM:

```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file to create your local `.env` file:

```bash
cp .env.example .env
```

Open the `.env` file in your text editor and configure your database settings and other environment variables:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 4. Generate Application Key

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 5. Run Migrations

Run a fresh migration to set up the database structure and seed default data (if any):

```bash
php artisan migrate:fresh --seed
```
*Note: Ensure your database server is running and the database exists.*

### 6. Compile Assets

Build the frontend assets:

```bash
npm run dev
# Or for production:
# npm run build
```

### 7. Run the Application

If you are not using Laragon/XAMPP's auto-virtual hosts, you can serve the application using Artisan:

```bash
php artisan serve
```

The application should now be accessible at `http://localhost:8000`.
