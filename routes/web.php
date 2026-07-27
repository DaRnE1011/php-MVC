<?php

$router->get(
    "/",
    [HomeController::class, "index"]
);

$router->get(
    "/tasks",
    [TaskController::class, "index"]
);

$router->get(
    "/tasks/create",
    [TaskController::class, "create"]
);

$router->get(
    "/tasks",
    [TaskController::class, "store"]
);

$router->get(
    "/tasks/{id}",
    [TaskController::class, "show"]
);

$router->get(
    "/tasks/{id}/edit",
    [TaskController::class, "edit"]
);

$router->post(
    "/tasks/{id}/update",
    [TaskController::class, "update"]
);

$router->get(
    "/tasks/{id}/delete",
    [TaskController::class, "delete"]
);

?>