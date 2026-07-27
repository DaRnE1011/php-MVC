<div class="d-flex justify-content-between aling-item-center mb-4">
    <div>
        <h1 class="mb-1">
            Список задач
        </h1>
        <p class="text-secondary mb-0">
            Всего задач: <?= count($tasks) ?>
        </p>
    </div>

    <a href="/tasks/create" class="btn btn-primary">
        Добавить задачу
    </a>
</div>

<?php if ($tasks === []): ?>
    <div class="alert alert-info">
        Задач пока нет
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="tavle table-hiver align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Дату создания</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= escape($task["id"]) ?></td>
                            <td>
                                <a 
                                    href="tasks/<?= escape($task["id"]) ?>" 
                                    class="text-decoration-none fw-semibold"
                                >
                                    <?= escape($task["title"]) ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($task["status"] === "new"): ?>
                                    <span class="badge text-bg-secondary">
                                        Новая
                                    </span>
                                <?php elseif ($task["status"] === "in_progress"): ?>
                                    <span class="badge text-bg-warning">
                                        В процессе
                                    </span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">
                                        Завершена
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= escape($task["created_at"]) ?>
                            </td>
                            <td class="text-end">
                                <a 
                                    href="/tasks/<?= escape($task["id"]) ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Открыть
                                </a>
                                <a
                                    href="/tasks/<?= escape($task["id"]) ?>/edit"
                                    class="btn btn-sm btn-outline-warning"
                                >
                                    Изменить
                                </a>
                                <form
                                    action="/tasks<?= escape($task["id"]) ?>"
                                    method="post"
                                    class="d-inline"
                                    onsubmit="return confirm('Удалить задачу?');"
                                >
                                    <?= csrfFiled() ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>