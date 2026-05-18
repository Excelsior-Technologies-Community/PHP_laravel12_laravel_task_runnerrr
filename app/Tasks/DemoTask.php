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