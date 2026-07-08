<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Observer\Weather\WeatherData;
use App\Observer\Weather\CurrentConditionDisplay;
use App\Observer\Weather\ForecastDisplay;

echo "=== Observer Pattern: Weather Station ===\n\n";

$weatherData = new WeatherData();

$currentDisplay = new CurrentConditionDisplay($weatherData);
$forecastDisplay = new ForecastDisplay($weatherData);

echo "First measurement:\n";
$weatherData->changeMeasurements(80, 65, 30.4);
echo "\n";

echo "Second measurement:\n";
$weatherData->changeMeasurements(75, 70, 29.2);
echo "\n";

echo "Third measurement:\n";
$weatherData->changeMeasurements(82, 55, 29.8);
echo "\n";
