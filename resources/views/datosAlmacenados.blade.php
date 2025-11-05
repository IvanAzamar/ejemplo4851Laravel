<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
</head>
<body>
    <h1>Resultados del Formulario</h1>
    <ul>
        <li><strong>Nombre:</strong> {{ $datos['nombre'] }}</li>
        <li><strong>Email:</strong> {{ $datos['email'] }}</li>
        <li><strong>Género:</strong> {{ $datos['genero'] }}</li>
        <li><strong>Color favorito:</strong> <span style="background-color:{{ $datos['color'] }};">{{ $datos['color'] }}</span></li>
        <li><strong>Fecha de nacimiento:</strong> {{ $datos['fecha'] }}</li>
    </ul>
</body>
</html>
