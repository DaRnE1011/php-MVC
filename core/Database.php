<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = require BASE_PATH . "/config/database.php";

        $dsn = sprintf(
            "mysql:host=%s;port=%s;dbname=%s;charset=%s",
            $confing["host"],
            $confing["port"],
            $confing["database"],
            $confing["charset"]
        );

        try {
            self::$connection = new PDO(
                $dsn, $config["username"], $config["password"],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $exception) {
            http_response_code(500);

            exit(
                "Не удалось подключиться к базе данных: "
                . escape($exception->getMessage())
            );
        }

        return self::$connection;
    }
}

?>