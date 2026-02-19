<?php

require_once "Car.php";

$car = new Car("Red", "Audi", 2020, "Hybrid");

echo $car->propulsionSystems[1]->work();
