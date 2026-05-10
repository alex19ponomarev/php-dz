<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Вопросы</title>
</head>
<body>
	<h2>Вопрос 1 (один правильный ответ)</h2>
<p>Что такое PHP?</p>
<form>
<input type="radio" name="q1" value="a"> Язык программирования<br>
<input type="radio" name="q1" value="b"> База данных<br>
<input type="radio" name="q1" value="c"> Веб-сервер<br>
<input type="radio" name="q1" value="d"> Текстовый редактор<br>
</form>
<h2>Вопрос 2 (может быть несколько правильных ответов)</h2>
<p>Выберите все языки программирования:</p>
<form>
<input type="checkbox" name="q2a" value="a"> PHP<br>
<input type="checkbox" name="q2b" value="b"> HTML<br>
<input type="checkbox" name="q2c" value="c"> JavaScript<br>
<input type="checkbox" name="q2d" value="d"> CSS<br>
</form>
<h2>Вопрос 3 (развернутый ответ)</h2>
<p>Что такое массив в PHP?</p>
<textarea rows="4" cols="50"></textarea>
</body>
</html>


<?php
//$name = "Alex";
//$age = 20;
//echo "Hello! My name is '" . $name . "'<br>";
//echo "I’m " . $age;
//$a=5;
//$b=3;
//$rez = $a+$b; 
//echo "'" . $a . "' + '" . $b . "' = " . $rez;
$a=10;
$b=20;
$a=$a+$b;
$b=$a-$b;
$a=$a-$b;
echo "Теперь a = " . $a . ", b = " . $b;
$tag='div';
$background_color='lightblue';
$color='black';
$width = '200px';
$height = '100px';
echo "<$tag style='background-color: $background_color; color: $color; width: $width; height: $height; border: 1px solid #000; display: flex; align-items: center; justify-content: center;'>Это пример стилизованного тега</$tag>";
?>

