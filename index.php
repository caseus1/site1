<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тренировка Git</title>
	<link rel="stylesheet" href="style.css">
#    <style>
#        body {
#            font-family: system-ui, -apple-system, sans-serif;
#            max-width: 600px;
#            margin: 50px auto;
#            padding: 20px;
#            text-align: center;
#            background: #f5f5f5;
#        }
#        .card {
#            background: white;
#            border-radius: 16px;
#            padding: 40px;
#            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
#        }
#        h1 { color: #f05032; margin-top: 0; }
#        .git-icon { font-size: 64px; margin-bottom: 20px; }
#        .status {
#            background: #282a36;
#            color: #50fa7b;
#            padding: 15px;
#            border-radius: 8px;
#            font-family: monospace;
#            text-align: left;
#            margin-top: 30px;
#        }
#    </style>
</head>
<body>
    <div class="card">
        <div class="git-icon">🐙</div>
        <h1>Git тренировка</h1>
        <p>Этот проект создан для практики работы с Git и GitHub.</p>
        <hr>
        <h3>Заглушка: сайт в разработке</h3>
        <p>Здесь скоро появится что-то интересное. А пока — учимся коммитить, пушить и мержить! 🚀</p>
        <div class="status">
            $ git status<br>
            > Всё готово для экспериментов<br>
            > Попробуй: add, commit, push, pull
        </div>
        <p style="font-size: 12px; color: #888; margin-top: 30px;">
            PHP version: <?= phpversion() ?>
        </p>
    </div>
</body>
</html>
