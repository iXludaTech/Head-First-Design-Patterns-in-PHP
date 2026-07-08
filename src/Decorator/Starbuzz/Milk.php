<?php declare(strict_types=1);

namespace App\Decorator\Starbuzz;

use App\Decorator\Starbuzz\Enum\ServingSize;
use function sprintf;

class Milk extends CondimentDecorator
{
    public function getCost(): float
    {
        return $this->computeCost() + $this->beverage->getCost();
    }

    public function getDescription(): string
    {
        return sprintf('%s, with milk', $this->beverage->getDescription());
    }

    protected function computeCost(): float
    {
        return match ($this->beverage->getSize()) {
            ServingSize::Small  => 0.10,
            ServingSize::Medium => 0.15,
            ServingSize::Large  => 0.20,
        };
    }
}
