<?php

namespace App\Controllers;

class Tasks extends BaseController
{
    /**
     * Show all tasks (GET /tasks).
     */
    public function index(): string
    {
        return 'Tasks List Page — coming soon with Views and Models!';
    }

    /**
     * Show a single task by ID (GET /tasks/123).
     */
    public function show(int $id): string
    {
        return 'Viewing Task #' . $id;
    }
}
