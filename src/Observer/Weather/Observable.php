<?php declare(strict_types=1);

namespace App\Observer\Weather;

use App\Observer\ObserverCollection;
use App\Observer\Weather\Contract\Observer;
use App\Observer\Weather\Contract\Subject;

abstract class Observable implements Subject
{
    private ObserverCollection $observerCollection;
    private bool $changed = false;

    public function __construct()
    {
        $this->observerCollection = new ObserverCollection();
    }

    protected function getObservers(): array
    {
        return $this->observerCollection->getObservers();
    }

    public function registerObserver(Observer $observer): void
    {
        $this->observerCollection->add($observer);
    }

    public function removeObserver(Observer $observer): void
    {
        $this->observerCollection->remove($observer);
    }

    public function notifyObservers(): void
    {
        if ($this->changed) {
            foreach ($this->getObservers() as $observer) {
                $observer->update($this);
            }
            $this->changed = false;
        }
    }

    public function setChanged(): void
    {
        $this->changed = true;
    }
}
