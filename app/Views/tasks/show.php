<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0">
                    <?= escape($task["title"]) ?>
                </h1>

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
            </div>

            <div class="card-body">
                <h2 class="h6 text-secondary">
                    Описание
                </h2>

                <?php if ($task["description"]): ?>
                    <p class="card-text">
                        <?= nl2br(escape($task["description"])) ?>
                    </p>
                <?php else: ?>
                    <p class="text-secondary">
                        Описание отсутствует
                    </p>
                <?php endif; ?>
            </div>

            <hr>

            <dl class="row mb-0">
                <dt class="col-sm-4">
                    Индетифекатор
                </dt>
                <dd class="col-sm-8">
                    <?= escape($task["id"]) ?>
                </dd>

                <dt class="col-sm-4">
                    Создана
                </dt>
                <dd class="col-sm-8">
                    <?= escape($task["created_at"]) ?>
                </dd>

                <dt class="col-sm-4">
                    Изменена
                </dt>
                <dd class="col-sm-8">
                    <?= escape($task["update_at"]) ?>
                </dd>
            </dl>
        </div>

        <div class="card-footer d-flex gap-2">
            <a href="/tasks/<?= escape($task["id"]) ?>/edit" class="btn btn-warning">
                Изменить
            </a>
            <a href="/tasks" class="btn btn-secondary">К списку</a>
            <from
                action="/tasks/<?= escape($task["id"]) ?>/delete"
                method="post"
                class="ms-auto"
                onsubmit="return confirm('Удалить задачу?');">
                <?= csrfFiled() ?>
                <button type="submit" class="btn btn-danger">
                    Удалить
                </button>
            </from>

        </div>
    </div>
</div>