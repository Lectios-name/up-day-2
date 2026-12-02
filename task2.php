<?php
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
}

// --- Класс Cart ---
class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "<h3>Чек</h3>";
        echo "<ul>";
        foreach ($this->items as $item) {
            echo "<li>{$item->title} - {$item->price} руб.</li>";
        }
        echo "</ul>";

        $total = $this->getTotal();
        $count = $this->getCount();

        echo "<p>Товаров: <b>$count</b></p>";
        echo "<p>Сумма: <b>$total руб.</b></p>";

        if ($total > 10000) {
            $discount = $total * 0.05;
            $finalPrice = $total - $discount;
            echo "<p style='color:green;'>Скидка 5%: <b>-$discount руб.</b></p>";
            echo "<p><b>К оплате: $finalPrice руб.</b></p>";
        }
        echo "<hr>";
    }

    public static function getTotalCarts() {
        return self::$totalCarts;
    }
}

echo "<h2>Интернет-магазин</h2>";

$cart1 = new Cart();
$cart1->addProduct(new Product("Смартфон", 25000));
$cart1->addProduct(new Product("Наушники", 3500));
$cart1->addProduct(new Product("Чехол", 800));
$cart1->addProduct(new Product("Защитное стекло", 450));
$cart1->printReceipt();

$cart2 = new Cart();
$cart2->addProduct(new Product("Книга по PHP", 1200));
$cart2->printReceipt();

echo "<p><b>Всего создано корзин:</b> " . Cart::getTotalCarts() . "</p>";
