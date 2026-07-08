<?php declare(strict_types=1);

namespace App\Observer\Weather;

class WeatherData extends Observable
{
    private float $temperature = 0.0;
    private float $humidity    = 0.0;
    private float $pressure    = 0.0;

    public function getTemperature(): float
    {
        return $this->temperature;
    }

    public function getHumidity(): float
    {
        return $this->humidity;
    }

    public function getPressure(): float
    {
        return $this->pressure;
    }

    public function measureChanged(): void
    {
        $this->setChanged();
        $this->notifyObservers();
    }

    public function changeMeasurements(float $temperature, float $humidity, float $pressure): void
    {
        $this->temperature = $temperature;
        $this->humidity    = $humidity;
        $this->pressure    = $pressure;
        $this->measureChanged();
    }
}
