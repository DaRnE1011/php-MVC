<?php

declare(strict_types=1);

abstract class Controller
{
    protected function render(
        string $viewName,
        array $data = []
    ) : void{
        view($viewName, $data);
    }

    protected function redirectTo(
        string $url
    ) : never {
        redirect($url);
    }
}

?>