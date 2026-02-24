<?php

require_once "Car.php";

$car = new Car("Spainis", "Audi", 1992, "Hybrid");

echo $car->propulsionSystems[0]->work();
