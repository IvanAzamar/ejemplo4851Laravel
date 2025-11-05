<!DOCTYPE html>
<html>
<head>
    <title>Formulario</title>
</head>
<body>
    <h1>Ingresa tu nombre</h1>
    <form method="POST" action="{{ route('form.submit') }}">
        @csrf
        <input type="text" name="nombre" placeholder="Escribe tu nombre" required>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>