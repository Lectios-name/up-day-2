<?php
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        $timestamp = date("d.m.Y H:i:s");
        $formattedText = $text;

        if (self::$uppercase) {
            $formattedText = mb_strtoupper($text);
        }

        return "[$timestamp] $formattedText";
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    public function log($message) {
        $channel = $this->getChannel();
        $formattedMessage = $this->format($message);
        echo "[$channel -> {$this->recipient}] $formattedMessage<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification {
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Email";
    }
}

class SmsNotification extends Notification {
    public function send($message) {
        echo "SMS на номер {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "SMS";
    }
}

class PushNotification extends Notification {
    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Push";
    }
}

function notifyAll(array $channels, $message) {
    echo "<h3>Рассылка уведомления: $message</h3>";
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
        echo "<br>";
    }
}


echo "<h1>Задание 2 - Система уведомлений</h1>";

$notifications = [
    new EmailNotification("student@mail.ru"),
    new SmsNotification("+7-900-123-45-67"),
    new PushNotification("user123")
];

notifyAll($notifications, "Завтра учебная практика будет на дистанте");

echo "<hr>";

echo "<h2>Рассылка с включённым uppercase (дополнительный пункт):</h2>";
Formatter::$uppercase = true; 
notifyAll($notifications, "Внимание! Изменение расписания!");

Formatter::$uppercase = false;


