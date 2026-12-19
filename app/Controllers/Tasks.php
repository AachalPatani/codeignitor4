<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Tasks extends BaseController
{
    /**
     * Temporary sample data (we will replace this with a Database & Model in Commit 4).
     */
    private array $sampleTasks = [
        1 => [
            'id'          => 1,
            'title'       => 'Learn CodeIgniter 4 Routes',
            'description' => 'Understand how Routes.php maps URLs to Controller methods.',
            'done'        => true,
        ],
        2 => [
            'id'          => 2,
            'title'       => 'Learn CodeIgniter 4 Views',
            'description' => 'Build HTML templates, pass data from controllers, and use layouts.',
            'done'        => false,
        ],
        3 => [
            'id'          => 3,
            'title'       => 'Learn CodeIgniter 4 Models',
            'description' => 'Connect a database, run migrations, and perform CRUD with Models.',
            'done'        => false,
        ],
    ];

    /**
     * Show all tasks (GET /tasks).
     */
    public function index(): string
    {
        return view('tasks/index', [
            'title' => 'My Tasks',
            'tasks' => $this->sampleTasks,
        ]);
    }

    /**
     * Show a single task by ID (GET /tasks/123).
     */
    public function show(int $id): string
    {
        if (! isset($this->sampleTasks[$id])) {
            throw PageNotFoundException::forPageNotFound("Task #{$id} not found.");
        }

        return view('tasks/show', [
            'title' => $this->sampleTasks[$id]['title'],
            'task'  => $this->sampleTasks[$id],
        ]);
    }
}
