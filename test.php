<?php
$db = new PDO('mysql:host=localhost;dbname=u1345284_default', 'mikele063', 'Mikele0013');
$db->exec("INSERT INTO addresses (address) VALUES ('Тест от " . date('Y-m-d H:i:s') . "')");
echo "Запрос выполнен. Проверьте таблицу.";
