
# Help Queue

A Laravel web application that allows students to ask for help and manage a help queue.

## Features

- Create a ticket to ask for help.
- Display all tickets in the queue.
- Organize tickets by topic.
- Change ticket status:
  - waiting
  - helping
  - done
- Display the position of a waiting ticket.
- View tickets related to a specific topic.
- Access the waiting queue data in JSON format.

## Requirements

- PHP
- Composer
- Laravel
- Node.js and npm
- SQLite

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/sirinhleili2005-hash/help-queue.git
```

### 2. Open the project folder

```bash
cd help-queue
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install JavaScript dependencies

```bash
npm install
```

### 5. Create the environment file

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For Linux/macOS:

```bash
cp .env.example .env
```

### 6. Generate the application key

```bash
php artisan key:generate
```

### 7. Create the SQLite database

For Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

For Linux/macOS:

```bash
touch database/database.sqlite
```

Make sure that the `.env` file uses SQLite:

```env
DB_CONNECTION=sqlite
```

### 8. Run migrations and seed the database

```bash
php artisan migrate --seed
```

### 9. Start the development environment

```bash
composer run dev
```

### 10. Open the application

Visit:

http://127.0.0.1:8000

## Useful Routes

| Route | Description |
|---|---|
| `/tickets` | Display the help queue |
| `/tickets/create` | Create a ticket |
| `/topics/{topic}` | Display tickets by topic |
| `/queue.json` | Get waiting tickets in JSON format |

## Technologies

- PHP
- Laravel
- Blade
- SQLite
- JavaScript and npm
- Git and GitHub
