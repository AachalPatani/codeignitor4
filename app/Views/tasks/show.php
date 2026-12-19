<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <p><a href="/tasks">&larr; Back to Tasks</a></p>

    <div class="card">
        <h1><?= esc($task['title']) ?></h1>
        <p>
            Status:
            <span class="badge <?= $task['done'] ? 'done' : '' ?>">
                <?= $task['done'] ? 'Done' : 'Pending' ?>
            </span>
        </p>
        <p><?= esc($task['description']) ?></p>
    </div>
<?= $this->endSection() ?>
