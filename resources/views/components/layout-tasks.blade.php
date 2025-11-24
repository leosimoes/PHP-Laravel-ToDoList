<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="color-scheme" content="light">
</head>
<body class="min-h-screen h-full flex flex-col bg-gray-50 text-gray-900">
    {{ $slot }}
</body>
</html>
