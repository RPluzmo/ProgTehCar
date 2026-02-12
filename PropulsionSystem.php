<?php
abstract class PropulsionSystem
{
    public function __construct(
        public float $power,
        public string $fuelType,
        protected float $efficiency
    ) {}

    abstract public function work(): string;
}