<?php

declare(strict_types=1);

session_start();

define("BASE_PATH", dirname(__DIR__));

require_once BASE_PATH . "/helpers.php";

spl_autoload_register(function (string $className) : void {
    $directories = [
        BASE_PATH . "/core/",
        BASE_PATH . "/app/Controllers/",
        BASE_PATH . "/app/Models"
    ];

    foreach ($directories as $directory) {
        $filePath = $directory . $className . ".php";

        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});

$router = new Router();
require_once BASE_PATH . "/routes/web.php";
$router->dispatch(
    $_SERVER["REQUEST_METHOD"],
    $_SERVER["REQUEST_URI"]
);

?>