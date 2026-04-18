<?php

if (isset($_POST['name'])) {
    $name = htmlspecialchars($_POST['name']);
}

if (isset($_POST['nickname'])) {
    $nickname = htmlspecialchars($_POST['nickname']);
}

if (isset($_POST['view'])) {
    $view = htmlspecialchars($_POST['view']);
}

if (isset($_POST['phone'])) {
    $phone = htmlspecialchars($_POST['phone']);
}

$myaddres = "konstantinzadoro@gmail.com"; 

// Сформируем содержимое письма
$subject = "Новая запись из формы";
$message = "
    <!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <title>Новое сообщение</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                padding: 20px;
                background-color: #f9f9f9;
                color: #333;
            }
            .container {
                padding: 20px;
                border: 1px solid #ccc;
                background: #fff;
                border-radius: 5px;
            }
            h2 {
                color: #007BFF;
            }
            p {
                line-height: 1.6;
            }
            .footer {
                margin-top: 20px;
                font-size: 12px;
                color: #777;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Получено новое сообщение</h2>
            <p><strong>Имя:</strong> $name</p>
            <p><strong>Кличка питомца:</strong> $nickname</p>
            <p><strong>Вид питомца:</strong> $view</p>
            <p><strong>Номер телефона:</strong> $phone</p>
        </div>
        <div class='footer'>
            <p>Это сообщение было отправлено через форму обратной связи.</p>
        </div>
    </body>
    </html>
";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html; charset=UTF-8" . "\r\n";
$headers .= "From: <$myaddres>" . "\r\n";

// Отправка письма
$send = mail($myaddres, $subject, $message, $headers);

// Переход на страницу после отправки
header('Location: index.html');
exit(); // Убедитесь, что скрипт завершает выполнение после перенаправления
?>
