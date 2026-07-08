<?php declare(strict_types=1);

namespace App\Strategy\Duck;

class MuteQuack implements QuackBehaviour
{
    public function quack(): string
    {
        return "Silence";
    }
}
