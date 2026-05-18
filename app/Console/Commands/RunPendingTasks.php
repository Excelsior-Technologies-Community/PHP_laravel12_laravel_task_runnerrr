<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;

class RunPendingTasks extends Command
{
    protected $signature = 'tasks:run';

    protected $description = 'Run pending tasks';

    public function handle()
    {
        $tasks = Task::where('status', 'pending')->get();

        foreach ($tasks as $task) {
            $task->update([
                'status' => 'completed'
            ]);

            $this->info("Task Completed: {$task->title}");
        }
    }
}