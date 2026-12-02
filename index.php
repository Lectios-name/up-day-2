<?php
echo "1 пример<br>";
class Student {
    public $name;    // свойство: имя
    public $group;   // свойство: группа

    // метод: действие объекта
    public function introduce() {
        echo "Привет! Я {$this->name} из группы {$this->group}.<br>";
    }
    public function changeGroup($newGroup) {
        $this->group = $newGroup;
    }
}

// Создаём объекты (экземпляры класса)
$ivan = new Student();
$ivan->name  = "Иван";
$ivan->group = "ИС-21";
$ivan->introduce();

$maria = new Student();
$maria->name  = "Мария";
$maria->group = "ИС-22";
$maria->introduce();

$vova = new Student();
$vova->name  = "Вова";
$vova->group = "ИС-72";
$vova->introduce();
$vova->changeGroup("ИС-77");
echo "После смены группы:<br>";
$vova->introduce();

echo "<br>2 пример<br>";
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = (float)$price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

$phone = new Product("Смартфон", 25000);
$phone->printInfo();
echo "Со скидкой 10%: " . $phone->priceWithDiscount(10) . " руб.<br>";

$book = new Product("Учебник по PHP", 900);
$book->printInfo();

echo "<br>3 пример<br>";
class BankAccount {
    private $balance = 0;   // снаружи менять НЕЛЬЗЯ
    public $owner;

    public function __construct($owner) {
        $this->owner = $owner;
    }

    // «сеттер»: изменяет баланс с проверкой
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;  // недостаточно средств
    }

    // «геттер»: только чтение
    public function getBalance() {
        return $this->balance;
    }
}

$acc = new BankAccount("Иван");
$acc->deposit(1000);
echo "Баланс: " . $acc->getBalance() . " руб.<br>";
$acc->withdraw(300);
// $acc->balance = -99999;  // ОШИБКА! свойство private
echo "Баланс после снятия 300: " . $acc->getBalance() . " руб.<br>";   // 700

echo "<br>4 пример<br>";
class User {
    public $name;
    public static $count = 0;   // общий для всех объектов

    public function __construct($name) {
        $this->name = $name;
        self::$count++;           // увеличиваем счётчик класса
    }

    public static function getCount() {
        return self::$count;
    }
}

new User("Анна");
new User("Борис");
new User("Вера");

echo "Создано пользователей: " . User::getCount();   // 3