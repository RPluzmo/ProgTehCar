<?php
require_once "Car.php";

$car = new Car("Green", "Toyota", 2023, "Hybrid");
foreach ($car->propulsionSystems as $motor) {
    if ($motor instanceof ElectricMotor) {
        echo $motor->work();
    }
}