<?php
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
	Artisan::call('migrate');
});

it('creates token for existing client', function () {
	$client = Client::factory()->create(['name' => 'TestClient']);

	$this->artisan('sanctum:create-client-token', ['name' => 'TestClient'])
		->assertExitCode(0);
	
	$this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $client->id]);
	$this->assertNotNull($client->tokens()->first()->token);
});

it('creates new client and token', function () {
	$this->artisan('sanctum:create-client-token', ['name' => 'NewClient'])
		->expectsConfirmation("Client with name 'NewClient' not found. Would you like to create it?", 'yes')
		->expectsOutput("Client created with name: NewClient")
		->assertExitCode(0);

	$this->assertDatabaseHas('clients', ['name' => 'NewClient']);
	$client = Client::where('name', 'NewClient')->first();
	$this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $client->id]);
	$this->assertNotNull($client->tokens()->first()->token);
});

it('handles client not found and not created', function () {
	$this->artisan('sanctum:create-client-token', ['name' => 'NonExistentClient'])
		->expectsConfirmation("Client with name 'NonExistentClient' not found. Would you like to create it?", 'no')
		->expectsOutput('Client not found and not created.')
		->assertExitCode(1);

	$this->assertDatabaseMissing('clients', ['name' => 'NonExistentClient']);
});

it('handles duplicate client names', function () {
	Client::factory()->create(['name' => 'DuplicateClient']);

	$this->artisan('sanctum:create-client-token', ['name' => 'DuplicateClient'])
		->assertExitCode(0);

	$this->assertDatabaseCount('clients', 1);
	$this->assertDatabaseHas('clients', ['name' => 'DuplicateClient']);
});

it('handles invalid client names', function () {
	$this->artisan('sanctum:create-client-token', ['name' => ''])
		->expectsConfirmation("Client with name '' not found. Would you like to create it?", 'yes')
		->expectsOutput('Client name must be at least 3 characters long and not empty.')
		->assertExitCode(1);

	$this->assertDatabaseMissing('clients', ['name' => '']);
});

