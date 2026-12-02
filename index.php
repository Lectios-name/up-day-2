<?php
echo "1 пример<br>";
class Shop {
    const TAX_RATE = 20;            // НДС, %
    const FREE_DELIVERY_FROM = 3000; // бесплатная доставка от, руб.
    const CURRENCY = "руб.";

    public static function priceWithTax($price) {
        return $price + $price * self::TAX_RATE / 100;
    }
}

$price = 2500;
echo "Цена с НДС: " . Shop::priceWithTax($price) . " " . Shop::CURRENCY . "<br>";

if ($price >= Shop::FREE_DELIVERY_FROM) {
    echo "Доставка бесплатная!";
} else {
    echo "До бесплатной доставки не хватает "
       . (Shop::FREE_DELIVERY_FROM - $price) . " " . Shop::CURRENCY;
}

echo "<br><br>2 пример<br>";
class Person {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age  = $age;
        echo "[Создан объект Person: $name]<br>";
    }

    // Позволяет выводить объект через echo
    public function __toString() {
        return "{$this->name}, {$this->age} лет";
    }

    public function __destruct() {
        echo "[Объект {$this->name} удалён]<br>";
    }
}

$p = new Person("Иван", 20);
echo $p . "<br>";   // сработал __toString: "Иван, 20 лет"
// в конце скрипта сработает __destruct

echo "<br>3 пример<br>";
class Config {
    private $data = [];   // все настройки хранятся здесь

    // срабатывает при ЧТЕНИИ недоступного свойства
    public function __get($key) {
        return $this->data[$key] ?? "(не задано)";
    }

    // срабатывает при ЗАПИСИ в недоступное свойство
    public function __set($key, $value) {
        echo "[Сохраняю настройку: $key]<br>";
        $this->data[$key] = $value;
    }

    // срабатывает при isset($obj->key)
    public function __isset($key) {
        return isset($this->data[$key]);
    }
}

$cfg = new Config();
$cfg->siteName = "Мой сайт";    // сработал __set
$cfg->theme    = "тёмная";      // сработал __set

echo $cfg->siteName . "<br>";   // сработал __get
echo $cfg->language . "<br>";  // "(не задано)" — ошибки нет!

var_dump(isset($cfg->theme));    // true — сработал __isset

echo "<br><br>4 пример<br>";
class Finder {
    private $items = [
        "apple"  => "яблоко",
        "house"  => "дом",
        "cat"    => "кот",
    ];

    public function __call($name, $args) {
        // вызов вида $f->findApple() → ищем ключ "apple"
        if (str_starts_with($name, "find")) {
            $key = strtolower(substr($name, 4));
            return $this->items[$key] ?? "перевод не найден";
        }
        return "Метод $name не поддерживается";
    }
}

$f = new Finder();
echo $f->findApple() . "<br>";  // "яблоко"
echo $f->findCat() . "<br>";    // "кот"
echo $f->findDog() . "<br>";    // "перевод не найден"
echo $f->deleteAll() . "<br>";  // "Метод deleteAll не поддерживается"
?>