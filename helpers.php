<?php

declare(strict_types=1);

function view(string $viewName, array $data = []): void
{
    extract($data);

    $viewPath = BASE_PATH
        . "/app/Views/"
        . str_replace(".", "/", $viewName)
        . ".php";
    
    if (!file_exists($viewPath)) {
        throw new RuntimeException(
            "Представление {$viewName} не найдено"
        );
    }

    require BASE_PATH . "/app/Views/layouts/main.php";
}

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

function old(string $fileName, string $default = ""): string
{
    $value = $_SESSION["old"][$fileName] ?? $default;

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function flash(string $key, ?string $message = null): ?string
{
    if($message !== null) {
        $_SESSION["flash"][$key] = $message;
    }

    $value = $_SESSION["flash"][$key] ?? null;

    unset($_SESSION["flash"][$key]);

    return $value;
}

function escape(string|int|null $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function csrfToken(): string
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );
    }
    return $_SESSION["csrf_token"];
}

function csrfFiled(): string
{
    $token = escape(csrfToken());

    return <<<HTML
    <input type="hidden" name="_token" value="{$token}">
    HTML;
}

function verifyCsrf(): void
{
    $sessionToken = $_SESSION["csrf_token"] ?? "";
    $requestToken = $_POST["_token"] ?? "";

    if ($sessionToken === ""
        || $requestToken === ""
        || !hash_equals($sessionToken, $requestToken))
    {
        http_response_code(419); 

        exit("Ошибка CSRF: токен формы не действителен");
    }
}

function validationErrors(): array
{
    $errors = $_SESSION["errors"] ?? [];
    unset($_SESSION["errors"]);
    return $errors;
}

?>