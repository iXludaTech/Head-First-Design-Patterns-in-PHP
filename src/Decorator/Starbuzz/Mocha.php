<?php declare(strict_types=1);

namespace App\Decorator\Starbuzz;

use App\Decorator\Starbuzz\Enum\ServingSize;
use function sprintf;
use function ucfirst;

class Mocha extends CondimentDecorator
{
    public function getCost(): float
    {
        return $this->computeCost() + $this->beverage->getCost();
    }

    public function getDescription(): string
    {
        return ucfirst(sprintf('%s, mocha', $this->beverage->getDescription()));
    }

    protected function computeCost(): float
    {
        return match ($this->beverage->getSize()) {
            ServingSize::Small  => 1.00,
            ServingSize::Medium => 1.25,
            ServingSize::Large  => 1.45,
        };
    }
}
