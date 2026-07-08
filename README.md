# Head First Design Patterns in PHP

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat&logo=php)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

PHP implementations of the classic design patterns from **[Head First Design Patterns](https://www.oreilly.com/library/view/head-first-design/9781492077992/)** (2nd Edition) by O'Reilly Media.

**Owner:** [iXluda-Tech](https://github.com/iXludaTech)

The book examples are in Java; this repository ported them to **PHP 8.1+** using modern PHP features including typed properties, native enums, match expressions, and strict types.

---

## Requirements

- PHP **8.1** or higher
- [Composer](https://getcomposer.org/)

---

## Installation

```bash
composer require ixludatech/head-first-design-patterns-php
```

Or clone the repository and install dependencies:

```bash
git clone https://github.com/iXludaTech/HeadFirstDesignPatternsPHP.git
cd HeadFirstDesignPatternsPHP
composer install
```

---

## Project Structure

```
src/
├── Strategy/              # Strategy Pattern — Duck simulator
│   ├── Duck/
│   │   ├── Duck.php              # Abstract duck base class
│   │   ├── FlyBehaviour.php      # Fly behaviour interface
│   │   ├── FlyWithWings.php      # Concrete fly behaviour
│   │   ├── FlyNoWay.php          # Concrete fly behaviour
│   │   ├── FlyRocketPowered.php  # Concrete fly behaviour
│   │   ├── QuackBehaviour.php    # Quack behaviour interface
│   │   ├── Quack.php             # Concrete quack behaviour
│   │   ├── MuteQuack.php         # Concrete quack behaviour
│   │   ├── MallardDuck.php       # Mallard duck (flies with wings, quacks)
│   │   └── ModelDuck.php         # Model duck (can't fly, silent)
│   └── uml/uml.png
├── Observer/              # Observer Pattern — Weather monitoring station
│   ├── Collection.php            # Observer collection interface
│   ├── ObserverCollection.php    # Collection implementation
│   ├── Weather/
│   │   ├── Observable.php        # Abstract subject base class
│   │   ├── WeatherData.php       # Concrete subject (weather station)
│   │   ├── CurrentConditionDisplay.php  # Current conditions display
│   │   ├── ForecastDisplay.php   # Forecast display
│   │   └── Contract/
│   │       ├── Subject.php       # Subject interface
│   │       ├── Observer.php      # Observer interface
│   │       └── DisplayElement.php
│   └── uml/uml.png
└── Decorator/             # Decorator Pattern — Starbuzz coffee
    ├── Starbuzz/
    │   ├── Beverage.php              # Abstract beverage base class
    │   ├── CondimentDecorator.php    # Abstract decorator base class
    │   ├── Espresso.php              # Concrete beverage
    │   ├── DarkRoast.php             # Concrete beverage
    │   ├── Mocha.php                 # Concrete decorator (condiment)
    │   ├── Milk.php                  # Concrete decorator (condiment)
    │   └── Enum/
    │       └── ServingSize.php       # PHP 8.1 native enum (Small, Medium, Large)
    └── uml/uml.png
```

---

## Usage Examples

### Strategy Pattern — Duck Simulator

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Strategy\Duck\MallardDuck;
use App\Strategy\Duck\ModelDuck;
use App\Strategy\Duck\FlyRocketPowered;

$mallard = new MallardDuck();
$mallard->display();    // I am a real Mallard duck
$mallard->quack();      // Quack
$mallard->fly();        // Flying with my wings

$model = new ModelDuck();
$model->display();      // I'm a model duck
$model->fly();          // I cannot fly

$model->setFlyBehaviour(new FlyRocketPowered());
$model->fly();          // I am flying with a rocket, yep!
```

### Observer Pattern — Weather Station

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Observer\Weather\WeatherData;
use App\Observer\Weather\CurrentConditionDisplay;
use App\Observer\Weather\ForecastDisplay;

$weatherData = new WeatherData();

$currentDisplay = new CurrentConditionDisplay($weatherData);
$forecastDisplay = new ForecastDisplay($weatherData);

$weatherData->changeMeasurements(80, 65, 30.4);
// Current conditions: 80F degrees 65% humidity
// Weather condition is getting worse

$weatherData->changeMeasurements(75, 70, 29.2);
// Current conditions: 75F degrees 70% humidity
// Weather condition is improving
```

### Decorator Pattern — Starbuzz Coffee

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Decorator\Starbuzz\Espresso;
use App\Decorator\Starbuzz\DarkRoast;
use App\Decorator\Starbuzz\Mocha;
use App\Decorator\Starbuzz\Milk;
use App\Decorator\Starbuzz\Enum\ServingSize;

// A double-mocha dark roast (large)
$beverage = new DarkRoast();
$beverage->setSize(ServingSize::Large);
$beverage = new Mocha($beverage);
$beverage = new Mocha($beverage);
$beverage = new Milk($beverage);

echo $beverage->getDescription();  // Dark roast is the main thing, mocha, mocha, with milk
echo $beverage->getCost();         // 9.80 + 1.45 + 1.45 + 0.20 = 12.90
```

---

## Running the Examples

Run any example script with:

```bash
php examples/strategy.php
php examples/observer.php
php examples/decorator.php
```

---

## Patterns Implemented

| Pattern | Package | Description |
|---------|---------|-------------|
| **Strategy** | `App\Strategy\Duck` | Defines a family of algorithms (fly/quack behaviours), encapsulates each one, and makes them interchangeable at runtime. |
| **Observer** | `App\Observer\Weather` | Defines a one-to-many dependency between objects so that when one object changes state, all its dependents are notified and updated automatically. |
| **Decorator** | `App\Decorator\Starbuzz` | Attaches additional responsibilities to an object dynamically. Provides a flexible alternative to subclassing for extending functionality. |

---

## PHP 8+ Features Used

- **Strict types** (`declare(strict_types=1)`) on every file
- **Native enums** (PHP 8.1) — `ServingSize` replaces hand-rolled enum class
- **Match expressions** — Cleaner alternative to `switch` statements
- **Typed properties** — `string`, `float`, object type hints
- **Readonly properties**
- **PSR-4 autoloading** via Composer

---

## License

This project is licensed under the [MIT License](LICENSE).

---

*Implemented by [iXluda-Tech](https://github.com/iXludaTech)*
