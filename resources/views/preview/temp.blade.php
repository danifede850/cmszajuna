<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista previa de la página</title>
    <style>
        body { background: #f9f9f9; font-family: sans-serif; padding: 2rem; }
        pre { background: #222; color: #0f0; padding: 1rem; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>Vista previa de la página (estructura)</h1>
    <pre>{{ json_encode($view, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    <p style="color: #888;">Aquí puedes renderizar la estructura como en el front real.</p>
</body>
</html> 