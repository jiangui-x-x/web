<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автоматически загружает классы.
 *
 * @param string $class Имя класса
 * @return void
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes\\';
    $baseDir = __DIR__ . '/src/Classes/';

    if (str_starts_with($class, $prefix)) {
        $className = substr($class, strlen($prefix));
        $file = $baseDir . $className . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

$user1 = new User('Кирилл', 'kirill', '12345');
$user2 = new User('Амалия', 'alya', '67890');
$user3 = new User('Егор', 'egor', 'qwerty');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Евгения', 'admin', 'xo-xo-xo', 'Администратор');

$user->showInfo();