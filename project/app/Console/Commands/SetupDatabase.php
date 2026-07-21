<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;

class SetupDatabase extends Command
{
    protected $signature = 'db:setup';
    protected $description = 'Create the database if it does not exist, run migrations, and seed data';

    public function handle(): int
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $database = $config['database'];

        // Connect without specifying the database to create it if missing
        try {
            $pdo = new PDO(
                "{$config['driver']}:host={$config['host']};port={$config['port']}",
                $config['username'],
                $config['password']
            );
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->info("Database `{$database}` is ready.");
        } catch (PDOException $e) {
            $this->error("Could not connect to database server: " . $e->getMessage());
            return self::FAILURE;
        }

        $this->info('Running migrations...');
        $this->call('migrate', ['--force' => true]);

        $this->info('Seeding data...');
        $this->call('db:seed', ['--force' => true]);

        $this->info('Setup complete.');
        return self::SUCCESS;
    }
}
