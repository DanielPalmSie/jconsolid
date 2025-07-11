<?php

namespace App\Contracts\Service;

interface JackpotServiceInterface
{
	/**
	 * Get jackpot data based on business logic.
	 *
	 * @return array
	 */
	public function getJackpotData(): array;
	public function aggregateJackpotData(array $data): void;
}