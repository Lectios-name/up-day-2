<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    // Приватные свойства
    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name  = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Персонаж $this->name создан. HP: " . self::MAX_HP . ", уровень: 1.";
    }

    public function takeDamage($dmg) {
        $dmg = (int)$dmg;
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "$this->name получил урон $dmg. Текущее HP: $this->hp.";
    }

    public function heal($amount) {
        $amount = (int)$amount;
        $oldHp = $this->hp;
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $healed = $this->hp - $oldHp;
        $this->log[] = "$this->name вылечился на $healed HP. Текущее HP: $this->hp.";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "$this->name повысил уровень до $this->level.";
    }

    public function __toString() {
        return "Герой $this->name: HP $this->hp/" . self::MAX_HP . ", уровень $this->level";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);

            $target = isset($args[0]) ? $args[0] : "неизвестный враг";

            $this->log[] = "Атака оружием $weapon по цели $target: урон $damage.";

            return "Атака по $target оружием $weapon: нанесено $damage урона.";
        }

        $this->log[] = "Попытка использовать несуществующую способность: $name.";
        return "Такой способности нет";
    }

    public function printLog() {
        echo "<h3>Журнал событий ($this->name):</h3>";
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>";
        }
        echo "</ol>";
    }
}


echo "<h1>Задание 2 - Игровой персонаж</h1>";

$arthur = new GameCharacter("Артур");

echo "<p>" . $arthur->attackWithSword("Гоблин") . "</p>";
echo "<p>" . $arthur->attackWithBow("Эльф") . "</p>";
echo "<p>" . $arthur->attackWithFireball("Шаман-орк") . "</p>";

$arthur->takeDamage(30);

$arthur->heal(15);

$arthur->levelUp();

echo "<p>" . $arthur->fly() . "</p>";

echo "<h2>Текущее состояние персонажа (через echo):</h2>";
echo "<p><b>$arthur</b></p>";

$arthur->printLog();
