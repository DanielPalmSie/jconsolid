<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use JetBrains\PhpStorm\NoReturn;
use PDO;
use PDOException;

abstract class TestCase extends BaseTestCase {

    protected function setUp(): void
    {
        parent::setUp();
        $this->ensureTestDatabaseExists();
    }

    #[NoReturn] protected function ensureTestDatabaseExists(): void
    {
        $config = config('database.connections.' . config('database.default'));

        // Use root or admin-level connection (or one with privileges to create databases)
        $database = $config['database'];
        $config['database'] = null; // Connect to server without a specific DB

        try {
            $pdo = new PDO(
                "{$config['driver']}:host={$config['host']};port={$config['port']}",
                $config['username'],
                $config['password'],
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );

            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database`");
        } catch (PDOException $e) {
            dd($e);
        }
    }
}
