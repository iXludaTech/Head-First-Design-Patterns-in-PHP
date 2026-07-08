<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Decorator\Starbuzz\Espresso;
use App\Decorator\Starbuzz\DarkRoast;
use App\Decorator\Starbuzz\Mocha;
use App\Decorator\Starbuzz\Milk;
use App\Decorator\Starbuzz\Enum\ServingSize;

echo "=== Decorator Pattern: Starbuzz Coffee ===\n\n";

// Simple espresso
$beverage = new Espresso();
$beverage->setSize(ServingSize::Medium);
echo "Order 1: " . $beverage->getDescription() . "\n";
echo "Cost: $" . number_format($beverage->getCost(), 2) . "\n\n";

// Double-mocha dark roast with milk (large)
$beverage = new DarkRoast();
$beverage->setSize(ServingSize::Large);
$beverage = new Mocha($beverage);
$beverage = new Mocha($beverage);
$beverage = new Milk($beverage);
echo "Order 2: " . $beverage->getDescription() . "\n";
echo "Cost: $" . number_format($beverage->getCost(), 2) . "\n";
