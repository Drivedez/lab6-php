<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Опитування: Улюблена музика</title>
</head>
<body>

<h2>Опитування: Улюблена музика</h2>

<form action="submit.php" method="POST">
    <label>Ваше ім’я:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Який жанр музики ви слухаєте найчастіше?</label><br>
    <select name="genre">
        <option>Поп</option>
        <option>Реп</option>
        <option>Рок</option>
        <option>Класична</option>
        <option>Інше</option>
    </select><br><br>

    <label>Скільки годин на день ви слухаєте музику?</label><br>
    <input type="number" name="hours" min="0" max="24"><br><br>

    <label>Ваш улюблений виконавець (текст):</label><br>
    <input type="text" name="artist"><br><br>

    <button type="submit">Надіслати</button>
</form>

</body>
</html>
