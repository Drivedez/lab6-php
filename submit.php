<?php

date_default_timezone_set("Europe/Kiev");

$name = $_POST['name'];
$email = $_POST['email'];
$genre = $_POST['genre'];
$hours = $_POST['hours'];
$artist = $_POST['artist'];

$time = date("Y-m-d_H-i-s"); 
$displayTime = date("d.m.Y H:i:s");

$data = [
    "name" => $name,
    "email" => $email,
    "genre" => $genre,
    "hours" => $hours,
    "artist" => $artist,
    "submitted_at" => $displayTime
];

if (!file_exists("survey")) {
    mkdir("survey");
}

$filename = "survey/survey_" . $time . ".json";

file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));

echo "<h2>Дякуємо за участь!</h2>";
echo "Дата та час заповнення: <b>$displayTime</b><br>";
echo "Ваші відповіді збережено у файл: <b>$filename</b>";
?>
