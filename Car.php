<?php
require_once "Tire.php";
require_once "ICEngine.php";
require_once "ElectricMotor.php";

class Car
{
    private array $tires;
    public array $propulsionSystems;

    public function __construct(
        public string $color,
        public string $brand,
        private int $releaseYear,
        private string $propulsionType
    ) {
        $this->tires = [];
        for ($i = 0; $i < 4; $i++) {
            $this->tires[] = new Tire("R15", 2.2);
        }

        $this->propulsionSystems = [];
        if ($propulsionType === "ICE") {
            $this->propulsionSystems[] = new ICEngine(150, "Petrol", 0.3, 2.0, 4);
        } elseif ($propulsionType === "Electric") {
            $this->propulsionSystems[] = new ElectricMotor(120, "Electric", 0.9);
        } elseif ($propulsionType === "Hybrid") {
            $this->propulsionSystems[] = new ICEngine(150, "Petrol", 0.3, 2.0, 4);
            $this->propulsionSystems[] = new ElectricMotor(120, "Electric", 0.9);
        }
    }

    public function move(): void {}

    public function makeNoise(): string
    {
        return "Beep, beep!";
    }
}