<?php
class Fraction {
    private $numerator;
    private $denominator;

    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = (int)$numerator;

        if ($denominator == 0) {
            echo "<p>Внимание: знаменатель не может быть 0. "
               . "Используется значение по умолчанию (" . self::DEFAULT_DENOMINATOR . ").</p>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = (int)$denominator;
        }
    }

    public function __toString() {
        return $this->numerator . "/" . $this->denominator;
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

echo "<h1>Задание 1 - Класс Дробь</h1>";

echo "<h2>Дробь 3/4</h2>";
$f1 = new Fraction(3, 4);
echo "<p>Как строка (через __toString): <b>$f1</b></p>";
echo "<p>Через echo: $f1</p>";
echo "<p>Десятичное значение (->decimal): <b>" . $f1->decimal . "</b></p>";
echo "<p>Числитель (->numerator): " . $f1->numerator . "</p>";
echo "<p>Знаменатель (->denominator): " . $f1->denominator . "</p>";

echo "<h2>Дробь 10/0 (некорректный знаменатель)</h2>";
$f2 = new Fraction(10, 0);
echo "<p>Как строка: <b>$f2</b></p>";
echo "<p>Десятичное значение: <b>" . $f2->decimal . "</b></p>";

echo "<h2>Проверка несуществующего свойства</h2>";
echo "<p>Обращение к ->unknown: " . $f1->unknown . "</p>";

echo "<h2>Доступ к константе снаружи</h2>";
echo "<p>Fraction::DEFAULT_DENOMINATOR = " . Fraction::DEFAULT_DENOMINATOR . "</p>";
