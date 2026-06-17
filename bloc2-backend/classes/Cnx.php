<?php
// connexion MySQL (singleton)
final class Cnx
{
    private static ?PDO $base = null;

    public static function get(): PDO
    {
        if (self::$base === null) {
            self::$base = new PDO(
                sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4',
                    getenv('DB_HOST') ?: '127.0.0.1',
                    getenv('DB_NAME') ?: 'wakdo_combos'),
                getenv('DB_USER') ?: 'root',
                getenv('DB_PASS') ?: '',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$base;
    }
}
