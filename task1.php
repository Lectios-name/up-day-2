<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = (int)$pages;
    }

    private function validateYear($y) {
        $currentYear = (int)date("Y");
        if ($y < 1450 || $y > $currentYear) {
            return 0; 
        }
        return (int)$y;
    }

    
    public function getInfo() {
        $yearStr = ($this->year === 0) ? "год неизвестен" : "{$this->year} г.";
        $thickMark = $this->isThick() ? " — объёмное издание" : "";
        return "\"{$this->title}\", {$this->author}, {$yearStr}, {$this->pages} стр.{$thickMark}";
    }

    public function isThick() {
        return $this->pages > 500;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }
}

echo "<h2>Каталог библиотеки</h2>";

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
echo "<p>" . $book1->getInfo() . "</p>";

$book2 = new Book("Евгений Онегин", "А. С. Пушкин", 1833, 224);
echo "<p>" . $book2->getInfo() . "</p>";

$book3 = new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480);
echo "<p>" . $book3->getInfo() . "</p>";

echo "<h3>Проверка сеттера</h3>";
$book3->setYear(3000); 
echo "<p>После setYear(3000): " . $book3->getInfo() . "</p>";

$book3->setYear(2026); 
echo "<p>После setYear(2026): " . $book3->getInfo() . "</p>";

echo "<p>Год книги «{$book1->title}»: " . $book1->getYear() . "</p>";
