# Task Management System

## Setup Instructions

1. Install project dependencies:

```bash
composer install
```

2. Configure the database connection in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

3. Generate the application key:

```bash
php artisan key:generate
```

4. Run database migrations:

```bash
php artisan migrate
```

5. Seed the categories table:

```bash
php artisan db:seed
```

6. Start the Laravel development server:

```bash
php artisan serve
```

7. Open the application in a browser:

```text
http://127.0.0.1:8000
```

---

## Database Summary

The application uses a One-to-Many relationship between the Categories and Tasks tables.

A category can have many tasks, while each task belongs to only one category.

The relationship is implemented through the `category_id` foreign key in the `tasks` table.

Laravel Eloquent relationships used:

```php
// Category Model
public function tasks()
{
    return $this->hasMany(Task::class);
}
```

```php
// Task Model
public function category()
{
    return $this->belongsTo(Category::class);
}
```

Example:

- Work
  - Submit Report
  - Attend Meeting

- Study
  - Finish Capstone
  - Review Notes

This structure allows tasks to be organized and retrieved according to their assigned categories.