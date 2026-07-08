<?php declare(strict_types=1);

namespace App\Strategy\Duck;

abstract class Duck
{
    public function __construct(
        private FlyBehaviour $flyBehaviour,
        private QuackBehaviour $quackBehaviour,
    ) {}

    public function fly(): void
    {
        echo $this->flyBehaviour->fly();
    }

    public function quack(): void
    {
        echo $this->quackBehaviour->quack();
    }

    public function swim(): void
    {
        echo "All ducks float, even decoys!";
    }

    public function setFlyBehaviour(FlyBehaviour $flyBehaviour): void
    {
        $this->flyBehaviour = $flyBehaviour;
    }

    public function setQuackBehaviour(QuackBehaviour $quackBehaviour): void
    {
        $this->quackBehaviour = $quackBehaviour;
    }

    abstract public function display(): void;
}
