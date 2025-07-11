<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;
use Exception;

class CreateClientToken extends Command
{
	protected $signature = 'sanctum:create-client-token {name}';
	protected $description = 'Create a Sanctum token using the client name, with an option to create the client if not found';

    public function handle(): int
    {
        $name      = $this->argument('name');
        $exitCode  = self::SUCCESS;
        $client    = Client::where('name', $name)->first();

        if (!$client) {
            if ($this->confirm("Client with name '{$name}' not found. Would you like to create it?")) {

                if (!$this->isValidName($name)) {
                    $this->error('Client name must be at least 3 characters long and not empty.');
                    $exitCode = self::FAILURE;
                } else {
                    $client = Client::create(['name' => $name]);
                    $this->info("Client created with name: {$name}");
                }

            } else {
                $this->error('Client not found and not created.');
                $exitCode = self::FAILURE;
            }
        }

        if ($exitCode === self::SUCCESS && !$client) {
            $this->error('Client not found and not created.');
            $exitCode = self::FAILURE;
        }

        if ($exitCode === self::SUCCESS) {
            try {
                $token = $client->createToken('non-expiring-token');
                $this->info("Token created: {$token->plainTextToken}");
            } catch (Exception $e) {
                $this->error('Token creation failed');
                $exitCode = self::FAILURE;
            }
        }

        return $exitCode;
    }

    private function isValidName(string $name): bool
    {
        return trim($name) !== '' && mb_strlen($name) >= 3;
    }
}
