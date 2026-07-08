<?php declare(strict_types=1);

namespace App\Observer\Weather;

use App\Observer\Weather\Contract\DisplayElement;
use App\Observer\Weather\Contract\Observer;
use App\Observer\Weather\Contract\Subject;

class ForecastDisplay implements Observer, DisplayElement
{
    private float $lastPressure     = 0.0;
    private float $currentPressure = 29.92;

    public function __construct(Subject $subject)
    {
        $subject->registerObserver($this);
    }

    public function display(): void
    {
        if ($this->lastPressure > $this->currentPressure) {
            echo 'Weather condition is improving' . PHP_EOL;
        } else {
            echo 'Weather condition is getting worse' . PHP_EOL;
        }
    }

    public function update(Subject $subject): void
    {
        if ($subject instanceof WeatherData) {
            $this->lastPressure    = $this->currentPressure;
            $this->currentPressure = $subject->getPressure();
        }
        $this->display();
    }
}
