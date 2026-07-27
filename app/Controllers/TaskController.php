<?php

declare(strict_types=1);

class TaskController extends Controller
{
    private Task $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function index() : void {
        $tasks = $this->taskModel->all();

        $this->render("tasks.index", [
            "pageTitle" => "Список задач",
            "tasks" => $tasks
        ]);
    }

    public function show(string $id) : void {
        $task = $this->findTaskOrFail($id);

        $this->render("tasks.show", [
            "pageTitle" => $task["title"],
            "task" => $task
        ]);
    }

    public function create() : void {
        $errors = validationErrors();

        $this->render("tasks.create", [
            "pageTitle" => "Новая задач",
            "errors" => $errors
        ]);

        unset($_SESSION["old"]);
    }

    public function store() : never {
        verifyCsrf();

        $data = $this->getFromData();
        $errors = $this->validate($data);

        if ($errors !== []) {
            $_SESSION["errors"] = $errors;
            $_SESSION["old"] = $data;
        }

        $taskId = $this->taskModel->create($data);
        unset($_SESSION["old"]);

        flash("success", "Задача успешно создана.");
        
        $this->redirectTo("/tasks/{$taskId}");
    }

    public function edit(string $id) : void {
        $task = $this->findTaskOrFail($id);
        $errors = validationErrors();

        $this->render("tasks.edit", [
            "pageTitle" => "Редактирование задачи",
            "task" => $task,
            "errors" => $errors
        ]);

        unset($_SESSION["old"]);
    }

    public function update(string $id) : never {
        verifyCsrf();

        $task = $this->findTaskOrFail($id);

        $data = $this->getFromData();
        $errors = $this->validate($data);

        if ($errors !== []) {
            $_SESSION["errors"] = $errors;
            $_SESSION["old"] = $data;

            $this->redirectTo(
                "/tasks/{$task["id"]}/edit}"
            );
        }

        $this->taskModel->update(
            (int) $task["id"],
            $data
        );
        unset($_SESSION["old"]);

        flash("success", "Задача успешно обновлена.");
        
        $this->redirectTo("/tasks/{$task["id"]}}");
    }

    public function delete(string $id) : never {
        verifyCsrf();

        $task = $this->findTaskOrFail($id);

        $this->taskModel->delete(
            (int) $task["id"]
        );

        flash("success", "Задача успешно удалена.");
        
        $this->redirectTo("/tasks");
    }

    private function findTaskOrFail(string $id) : array {
        if (!ctype_digit($id)) {
            $this->abortNotFound();
        }

        $task = $this->taskModel->find((int) $id);

        if($task === null) {
            $this->abortNotFound();
        }

        return $task;
    }

    private function getFromData() : array {
        return [
            "title" => trim($_POST["title"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => trim($_POST["status"] ?? "new")
        ];
    }

    private function validate(array $data) : array {
        $errors = [];

        if ($data["title"] === "") {
            $errors["title"] = "Введите название задачи.";
        }
        if (mb_strlen($data["title"]) > 255) {
            $errors["title"] = "Название не должно превышать 255 символов.";
        }

        $allowedStatuses = [
            "new",
            "in_progress",
            "completed"
        ];

        if (!in_array($data["status"], $allowedStatuses, true)) {
            $errors["status"] = "Выбрано недопустимое состояние.";
        }
        
        return $errors;
    }

    private function abortNotFound() : never {
        http_response_code(404);
        view("errors.404");
        exit;
    }
}

?>