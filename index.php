<?php
echo "1 пример<br>";
class Vehicle {
    public $brand;
    public $speed;

    public function __construct($brand, $speed) {
        $this->brand = $brand;
        $this->speed = $speed;
    }

    public function move() {
        echo "{$this->brand} движется со скоростью {$this->speed} км/ч<br>";
    }
}

// Car наследует всё от Vehicle
class Car extends Vehicle {
    public $doors;

    public function __construct($brand, $speed, $doors) {
        parent::__construct($brand, $speed);  // вызов конструктора родителя
        $this->doors = $doors;
    }

    // переопределение метода родителя
    public function move() {
        echo "Автомобиль {$this->brand} ({$this->doors} дв.) едет по дороге<br>";
    }
}

class Bike extends Vehicle {
    public function move() {
        echo "Велосипед {$this->brand} катит по велодорожке<br>";
    }
}

$car  = new Car("Lada", 120, 4);
$bike = new Bike("Stels", 25);
$car->move();    // версия Car
$bike->move();   // версия Bike

echo "<br>2 пример<br>";
abstract class Shape {
    public $name;

    // абстрактный метод: тела нет, потомки ОБЯЗАНЫ его написать
    abstract public function getArea();

    // обычный метод: общий для всех потомков
    public function describe() {
        echo "{$this->name}: площадь = " . $this->getArea() . "<br>";
    }
}

class Rectangle extends Shape {
    public $w, $h;
    public function __construct($w, $h) {
        $this->name = "Прямоугольник";
        $this->w = $w; 
        $this->h = $h;
    }
    public function getArea() {
        return $this->w * $this->h;
    }
}

class Circle extends Shape {
    public $r;
    public function __construct($r) {
        $this->name = "Круг";
        $this->r = $r;
    }
    public function getArea() {
        return round(3.14159 * $this->r ** 2, 2);
    }
}

// new Shape();  // ОШИБКА: абстрактный класс нельзя создать!
(new Rectangle(5, 4))->describe();   // Прямоугольник: площадь = 20
(new Circle(3))->describe();        // Круг: площадь = 28.27

echo "<br>3 пример<br>";
interface PaymentMethod {
    public function pay($amount);
    public function getName();
}

class CardPayment implements PaymentMethod {
    public function pay($amount) {
        echo "Оплата картой: $amount руб. Комиссия 0%.<br>";
    }
    public function getName() { return "Банковская карта"; }
}

class SbpPayment implements PaymentMethod {
    public function pay($amount) {
        echo "Оплата по СБП: $amount руб. Переведите по QR-коду.<br>";
    }
    public function getName() { return "СБП"; }
}

// функция принимает ЛЮБОЙ объект, реализующий интерфейс
function checkout(PaymentMethod $method, $amount) {
    echo "Способ: " . $method->getName() . "<br>";
    $method->pay($amount);
}

checkout(new CardPayment(), 1500);
checkout(new SbpPayment(), 800);

echo "<br>4 пример<br>";
trait Logger {
    public function log($message) {
        $time = date("H:i:s");
        echo "[$time] $message<br>";
    }
}

trait HasTimestamps {
    public $createdAt;
    public function markCreated() {
        $this->createdAt = date("d.m.Y H:i");
    }
}

class Order {
    use Logger, HasTimestamps;   // подключили сразу два трейта

    public function __construct() {
        $this->markCreated();
        $this->log("Заказ создан");
    }
}

class Article {
    use Logger;   // а здесь нужен только логгер

    public function publish() {
        $this->log("Статья опубликована");
    }
}

$order = new Order();
(new Article())->publish();
?>