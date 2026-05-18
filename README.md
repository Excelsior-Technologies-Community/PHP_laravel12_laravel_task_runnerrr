# PHP_laravel12_laravel_task_runnerrr

## Project Description

PHP_laravel12_laravel_task_runnerrr is a Laravel 12 based Task Runner application that demonstrates how to integrate and use the `protonemedia/laravel-task-runner` package.

This project provides a practical implementation of:

- Laravel Task CRUD Operations
- Live Search Functionality
- Task Execution System
- Running Artisan Commands using Task Runner
- Blade UI Integration
- Task Dispatching System

The application allows users to create, update, delete, and search tasks while also demonstrating how Laravel Task Runner can execute custom shell commands and Artisan commands from inside a Laravel application.

---

# Features

## Task CRUD
- Create Task
- View Task List
- Edit Task
- Delete Task

## Live Search
- Search tasks instantly without page reload

## Laravel Task Runner
- Create custom tasks
- Dispatch tasks
- Execute Artisan commands
- Run shell commands

## UI Features
- Responsive Blade UI
- Simple and clean interface
- Task table layout
- Edit and create form UI

---

# Technologies Used

- PHP 8.2
- Laravel 12
- MySQL
- Blade Template Engine
- HTML
- CSS
- Protonemedia Laravel Task Runner
- Composer
- Laravel Artisan CLI

---

# Package Used

Install package:

```bash
composer require protonemedia/laravel-task-runner
```

Package:

```text
protonemedia/laravel-task-runner
```

---

# Installation Steps

## STEP 1: Create Laravel 12 Project

Open terminal / CMD and run:

```bash
composer create-project laravel/laravel PHP_laravel12_laravel_task_runnerrr "12.*"
```

Go inside project:

```bash
cd PHP_laravel12_laravel_task_runnerrr
```

### Explanation

Creates a fresh Laravel 12 application and moves into the project directory.

---

# STEP 2: Database Setup

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_runner
DB_USERNAME=root
DB_PASSWORD=
```

Create database in MySQL/phpMyAdmin:

```text
task_runner
```

Run migration:

```bash
php artisan migrate
```

### Explanation

Configures MySQL database connection and creates Laravel default tables.

---

# STEP 3: Install Laravel Task Runner Package

Run:

```bash
composer require protonemedia/laravel-task-runner
```

### Explanation

Installs the Laravel Task Runner package for executing shell commands and Artisan commands through Laravel tasks.

---

# STEP 4: Publish Configuration

Run:

```bash
php artisan vendor:publish --provider="ProtoneMedia\LaravelTaskRunner\ServiceProvider"
```

### Explanation

Publishes the task-runner configuration file.

---

# STEP 5: Create Task Model + Migration

Run:

```bash
php artisan make:model Task -m
```

Open migration file:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->text('description')->nullable();

            $table->string('priority')->default('medium');

            $table->timestamps();
        });
    }

    /**
     * Reverse migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
```

Run migration:

```bash
php artisan migrate
```

Open:

```text
app/Models/Task.php
```

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'priority'
    ];
}
```

### Explanation

Creates the Task model and database table structure for storing task records.

---

# STEP 6: Create Controller

Run:

```bash
php artisan make:controller TaskController
```

Open:

```text
app/Http/Controllers/TaskController.php
```

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // DISPLAY TASKS
    public function index(Request $request)
    {
        $search = $request->search;

        $tasks = Task::when($search, function ($query) use ($search) {

            $query->where('title', 'LIKE', "%{$search}%");

        })->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('tasks.create');
    }

    // STORE TASK
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index');
    }

    // EDIT PAGE
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // UPDATE TASK
    public function update(Request $request, Task $task)
    {
        $task->update($request->all());

        return redirect()->route('tasks.index');
    }

    // DELETE TASK
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
```

### Explanation

Creates TaskController to manage CRUD operations and live search functionality.

---

# STEP 7: Create Laravel Task

Run:

```bash
php artisan make:task DemoTask -c
```

Open:

```text
app/Tasks/DemoTask.php
```

```php
<?php

namespace App\Tasks;

use ProtoneMedia\LaravelTaskRunner\Task;

class DemoTask extends Task
{
    public function render(): string
    {
        return 'php artisan inspire';
    }
}
```

### Explanation

Creates a custom Laravel Task Runner task to execute Artisan commands.

---

# STEP 8: Route Setup

Edit:

```text
routes/web.php
```

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Tasks\DemoTask;

Route::get('/', function () {
    return redirect('/tasks');
});

Route::resource('tasks', TaskController::class);

// TASK RUNNER TEST
Route::get('/run-task', function () {

    $output = DemoTask::dispatch();

    return response()->json([
        'exit_code' => $output->getExitCode(),
        'successful' => $output->isSuccessful(),
        'message' => 'Laravel Task Runner Executed Successfully'
    ]);
});
```

### Explanation

Defines routes for CRUD operations and Task Runner execution testing.

---

# STEP 9: Blade Views

## resources/views/tasks/index.blade.php

Features:
- Task List
- Live Search
- Edit Button
- Delete Button
- Add Task Button

---

## resources/views/tasks/create.blade.php

Features:
- Add Task Form
- Validation
- UI Styling

---

## resources/views/tasks/edit.blade.php

Features:
- Edit Task Form
- Update Task
- Styled UI

---

# STEP 10: Run Project

Start development server:

```bash
php artisan serve
```

Open browser:

```text
http://127.0.0.1:8000/tasks
```
#Output 
<img width="1214" height="568" alt="image" src="https://github.com/user-attachments/assets/4ba29ac2-8f9b-46c4-bf92-99d81d89666d" />


Run task route:

```text
http://127.0.0.1:8000/run-task
```
# Expected Task Runner Output
<img width="787" height="412" alt="image" src="https://github.com/user-attachments/assets/61c6b945-8be8-4c8b-a564-65d5fa53338a" />
```

---

# Project Folder Structure

```text
PHP_laravel12_laravel_task_runnerrr/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── TaskController.php
│   │
│   ├── Models/
│   │   └── Task.php
│   │
│   └── Tasks/
│       └── DemoTask.php
│
├── bootstrap/
│
├── config/
│   └── task-runner.php
│
├── database/
│   ├── migrations/
│   │   └── xxxx_create_tasks_table.php
│   └── seeders/
│
├── public/
│
├── resources/
│   └── views/
│       └── tasks/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── vendor/
│
├── .env
├── artisan
├── composer.json
├── composer.lock
└── README.md
```


