# Quiz System

A dynamic quiz system built with Laravel that supports multiple question types,
media attachments, and extensible evaluation logic.

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Laravel 13.x

## Setup Instructions

### 1. Clone the repository

git clone <your-repo-url>
cd quiz-system

### 2. Install dependencies

composer install

### 3. Configure environment

cp .env.example .env
php artisan key:generate

### 4. Set up database

Update `.env` with your database credentials:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=

### 5. Run migrations

php artisan migrate

### 6. Create storage symlink

php artisan storage:link

### 7. Start the server

php artisan serve

Visit: http://127.0.0.1:8000

## Features

- Create quizzes with title and description
- 5 question types: Binary, Single Choice, Multiple Choice, Number, Text
- Image upload for questions and options
- YouTube video URL support
- Quiz attempt with instant scoring
- Detailed result page with correct answer review

## Timeline Estimate

**Estimated time to complete: 2-3 days**

### Breakdown

| Session           | Task                                                          |
| ----------------- | ------------------------------------------------------------- |
| Day 1 - Morning   | Project setup, migrations, models                             |
| Day 1 - Afternoon | Quiz creation + all 5 question types with image upload        |
| Day 2 - Morning   | Quiz attempt UI + Strategy Pattern evaluation engine          |
| Day 2 - Afternoon | Result page + debugging + testing all question types          |
| Day 3 - Morning   | Documentation (README, ARCHITECTURE, AI_USAGE) + final review |

### How I arrived at this estimate

Building the extensible evaluation engine with the Strategy Pattern
required careful design time — not just coding. Each question type
needed its own evaluator class while keeping the system open for
future types. Testing all 5 question types end-to-end and ensuring
correct evaluation logic added additional time. Documentation was
treated as a first-class deliverable, not an afterthought.
