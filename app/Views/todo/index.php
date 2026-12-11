<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo AI</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/todo.css') ?>">
</head>
<body>
    <header class="page-header">
        <h1>Todo AI</h1>
        <p class="summary">
            <?php if ($total === 0): ?>
                Belum ada tugas.
            <?php elseif ($done === $total): ?>
                Semua <?= esc($total) ?> tugas selesai.
            <?php else: ?>
                <?= esc($done) ?> dari <?= esc($total) ?> tugas selesai.
            <?php endif; ?>
        </p>
    </header>

    <main>
        <section class="panel" aria-labelledby="add-heading">
            <h2 id="add-heading">Tambah tugas</h2>

            <?php if ($error !== null): ?>
                <p class="alert" role="alert"><?= esc($error) ?></p>
            <?php endif; ?>

            <form class="add-form" method="post" action="<?= base_url('todos') ?>">
                <?= csrf_field() ?>
                <label for="title">Judul tugas</label>
                <div class="add-row">
                    <input
                        id="title"
                        name="title"
                        type="text"
                        maxlength="120"
                        placeholder="Contoh: Kerjakan latihan CodeIgniter"
                        value="<?= esc($oldTitle) ?>"
                        autocomplete="off"
                        required
                    >
                    <button class="button-primary" type="submit">Tambah</button>
                </div>
            </form>
        </section>

        <section class="panel" aria-labelledby="list-heading">
            <h2 id="list-heading">Daftar tugas</h2>

            <?php if ($todos === []): ?>
                <p class="empty">Belum ada tugas. Tambahkan tugas pertama lewat form di atas.</p>
            <?php else: ?>
                <ul class="todo-list">
                    <?php foreach ($todos as $todo): ?>
                        <li class="todo-item<?= $todo['done'] ? ' is-done' : '' ?>">
                            <span class="todo-title"><?= esc($todo['title']) ?></span>

                            <span class="todo-actions">
                                <form method="post" action="<?= base_url('todos/' . $todo['id'] . '/toggle') ?>">
                                    <?= csrf_field() ?>
                                    <button class="button-secondary" type="submit">
                                        <?= $todo['done'] ? 'Belum selesai' : 'Tandai selesai' ?>
                                    </button>
                                </form>

                                <form method="post" action="<?= base_url('todos/' . $todo['id'] . '/delete') ?>">
                                    <?= csrf_field() ?>
                                    <button class="button-danger" type="submit">Hapus</button>
                                </form>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>
