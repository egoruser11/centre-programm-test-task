<!DOCTYPE html>
<html>
<head>
    <title>Новая задача</title>
</head>
<body>
<h2>Вам назначена новая задача</h2>
<p><strong>Задача:</strong> {{ $task->title }}</p>
<p><strong>Описание:</strong> {{ $task->description }}</p>
<p><strong>Статус:</strong> {{ $task->status }}</p>
<p><strong>Срок выполнения:</strong> {{ $task->ended_at?->format('d.m.Y') ?? 'Не указан' }}</p>
<br>
<p>С уважением,<br>Система учета задач</p>
</body>
</html>
