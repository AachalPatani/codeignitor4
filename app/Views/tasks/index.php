<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <h1>My Tasks</h1>

    <?php foreach ($tasks as $task): ?>
        <div class="card">
            <h3>
                <a href="/tasks/<?= esc($task['id']) ?>">
                    <?= esc($task['title']) ?>
                </a>
            </h3>
            <span class="badge <?= $task['done'] ? 'done' : '' ?>">
                <?= $task['done'] ? 'Done' : 'Pending' ?>
            </span>
        </div>
    <?php endforeach; ?>
<?= $this->endSection() ?>
