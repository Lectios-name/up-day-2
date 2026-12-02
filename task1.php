<?php
abstract class Animal {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} играет с мячом.<br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} играет с мышкой.<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}


echo "<h1>Задание 1 - Зоопарк</h1>";

$animals = [
    new Dog("Рекс"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
    new Dog("Шарик"),
    new Cat("Барсик")
];

echo "<h2>Знакомство со всеми животными:</h2>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<h2>Игры только с домашними животными:</h2>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}

