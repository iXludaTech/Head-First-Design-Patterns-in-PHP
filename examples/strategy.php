<?php declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Strategy\Duck\MallardDuck;
use App\Strategy\Duck\ModelDuck;
use App\Strategy\Duck\FlyRocketPowered;

echo "=== Strategy Pattern: Duck Simulator ===\n\n";

$mallard = new MallardDuck();
echo "Mallard Duck:\n";
$mallard->display();
echo "\n";
$mallard->quack();
echo "\n";
$mallard->fly();
echo "\n\n";

$model = new ModelDuck();
echo "Model Duck:\n";
$model->display();
echo "\n";
$model->fly();
echo "\n";

echo "Model duck gets a rocket upgrade!\n";
$model->setFlyBehaviour(new FlyRocketPowered());
$model->fly();
echo "\n";
