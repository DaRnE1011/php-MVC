<div class="row justify-content-center">
    <div class="col-lg-8">
        < class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4 mb-0">
                    Новая задача
                </h1>
            </div>
            
            <div class="card-body">
                <form action="/tasks" method="post">
                    <?= csrfFiled() ?>

                    <label for="title" class="from-label">Название</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="<?= old("title") ?>"
                        class="from-control
                        <?= isset($errors["title"])
                            ? "is-invalid"
                            : ""?>">

                    <?php if (isset($errors["title"])): ?>
                        <div class="invalid-freedback">
                            <?= escape($errors["title"]) ?>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card-body">
                <form action="/tasks" method="post">
                    <?= csrfFiled() ?>

                    <label for="description" class="from-label">Описание</label>
                    <textarea
                        id="description"
                        type="text"
                        name="description"
                        class="from-control">
                        <?= old("description")?>
                    </textarea>
                </form>
            </div>

            <div>
                <from>
                    <div class="mb-3">
                        <label   label for="status" class="from-label">Статус</label>
                        <select
                            id="status"
                            name="status"
                            class="from-select"
                            <?= isset($errors["status"])
                                ? "is-invalid"
                                : ""?>">
                            <option 
                                value="new"
                                <?= old("status", "new") === "new"
                                    ? "selected"
                                    : "" ?>>
                                Новая
                            </option>
                            <option 
                                value="in_progress"
                                <?= old("status") === "in_progress"
                                    ? "selected"
                                    : "" ?>>
                                В процессе
                            </option>
                            <option 
                                value="completed"
                                <?= old("status") === "completed"
                                    ? "selected"
                                    : "" ?>>
                                Завершена
                            </option>
                        </select>

                        <?php if (isset($errors["status"])): ?>
                            <div class="invalid-freedback">
                                <?= escape($errors["status"]) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-promary">
                            Сохранить
                        </button>
                        <a href="/tasks" class="btn btn-outline-secondary">
                            Отмена
                        </a>
                    </div>
                </from>
            </div>
        </div>
    </div>
</div>