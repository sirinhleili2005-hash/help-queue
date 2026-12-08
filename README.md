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
- Access the queue data in JSON format.

## Requirements

- PHP
- Composer
- Laravel
- Node.js and npm
- SQLite

## Installation

1. Clone the repository:

```bash
git clone https://github.com/sirinhleili2005-hash/help-queue.git
```

2. Open the project folder:

```bash
cd help-queue
```

3. Install dependencies:

```bash
composer install
```

4. Create the environment file.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For Linux/macOS:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Create the SQLite database.

For Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

For Linux/macOS:

```bash
touch database/database.sqlite
```

7. Run migrations and seed the database:

```bash
php artisan migrate:fresh --seed
```

8. Start the Laravel server:

```bash
php artisan serve
```

9. Open the application:

http://127.0.0.1:8000

## Useful Routes

| Route | Description |
|---|---|
| `/tickets` | Display the help queue |
| `/tickets/create` | Create a ticket |
| `/topics/{topic}` | Display tickets by topic |
| `/queue.json` | Get queue data in JSON format |

## Technologies

- PHP
- Laravel
- Blade
- SQLite
- Git and GitHub