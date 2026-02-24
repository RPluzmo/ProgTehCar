<?php

require_once "PropulsionSystem.php"; 

class ICEngine extends PropulsionSystem
{
    public function __construct(
        float $power,
        string $fuelType,
        float $efficiency,
        public float $volume,
        private int $cylinderCount
    ) {
        parent::__construct($power, $fuelType, $efficiency);
    }

    public function work(): string
    {
        return "Brumm brumm";
    }
}
