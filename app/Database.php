<?php declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dbPath = __DIR__ . '/../database/database.sqlite';
        $dsn = 'sqlite:' . $dbPath;

        self::$connection = new PDO($dsn);
        self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::migrate();

        return self::$connection;
    }

    private static function migrate(): void
    {
        $sql = '
            CREATE TABLE IF NOT EXISTS assessments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                studyHours REAL NOT NULL,
                materialUnderstanding REAL NOT NULL,
                sleepQuality REAL NOT NULL,
                stressLevel REAL NOT NULL,
                masteredMaterial REAL NOT NULL,
                readinessScore REAL NOT NULL,
                readinessCategory TEXT NOT NULL,
                recommendation TEXT NOT NULL,
                fuzzyDetails TEXT,
                createdAt TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );
        ';

        self::$connection->exec($sql);
    }
}
