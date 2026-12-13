<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

$eol = (php_sapi_name() === 'cli') ? "\n" : "<br>\n";

echo "=== Демонстрация магических методов ===" . $eol;
$obj = new MagicClass();           // Вызов __construct при создании объекта
$obj->unknownMethod();             // Вызов __call при обращении к несуществующему методу
MagicClass::unknownStaticMethod(); // Вызов __callStatic при обращении к статическому методу
$x = $obj->unknownProp;            // Вызов __get при чтении несуществующего свойства
$obj->unknownProp = 123;           // Вызов __set при записи в несуществующее свойство
isset($obj->unknownProp);          // Вызов __isset при проверке isset()
unset($obj->unknownProp);          // Вызов __unset при удалении свойства через unset()
$serialized = serialize($obj);     // Вызов __serialize при сериализации объекта
unserialize($serialized);          // Вызов __unserialize при десериализации
echo $obj;                         // Вызов __toString при приведении объекта к строке
$obj();                            // Вызов __invoke при попытке вызвать объект как функцию
var_export($obj);                  // Вызов __set_state при экспорте через var_export()
echo $eol;
$cloned = clone $obj;              // Вызов __clone при клонировании объекта
var_dump($obj);                    // Вызов __debugInfo при выводе отладочной информации через var_dump()

echo $eol . "=== Геометрия в ООП ===" . $eol;
$t1 = new Point(2, 3);
$v1 = new Vector(3, 4);
$v2 = new Vector(0, 0);
$v3 = new Vector(-4, 3);

echo "Длина V1: " . $v1->length() . $eol;
echo "Длина V2 (нулевой): " . $v2->length() . " (isZero: " . ($v2->isZero() ? "Да" : "Нет") . ")" . $eol;
echo "Длина V3: " . $v3->length() . $eol;
echo "V3 перпендикулярен V1: " . ($v3->isPerpendicularTo($v1) ? "Да" : "Нет") . $eol;

$t1->moveX($v1->x);
$t1->moveY($v1->y);
echo "Новые координаты точки T1 после переноса на V1: ({$t1->x}, {$t1->y})" . $eol;

echo $eol . "=== Завершение скрипта (вызов __destruct) ===" . $eol;
