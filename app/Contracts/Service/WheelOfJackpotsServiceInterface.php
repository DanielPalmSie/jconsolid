<?php

namespace App\Contracts\Service;

interface WheelOfJackpotsServiceInterface {

    public function getData(): array;
	public function processJackpotData(array $items): void;
    public function deleteOldJackpotData(): void;
}
