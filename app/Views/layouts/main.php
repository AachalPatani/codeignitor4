<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Task Manager') ?> - CI4 Learning</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 760px; margin: 40px auto; padding: 0 20px; color: #222; line-height: 1.6; }
        nav { display: flex; gap: 16px; padding-bottom: 14px; border-bottom: 1px solid #ddd; margin-bottom: 24px; }
        nav a { text-decoration: none; color: #0b57d0; font-weight: 600; }
        nav a:hover { text-decoration: underline; }
        .card { border: 1px solid #e0e0e0; border-radius: 8px; padding: 14px 18px; margin-bottom: 12px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 12px; background: #eef3ff; color: #0b57d0; }
        .badge.done { background: #e6f4ea; color: #137333; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/tasks">Tasks</a>
        <a href="/about">About</a>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
