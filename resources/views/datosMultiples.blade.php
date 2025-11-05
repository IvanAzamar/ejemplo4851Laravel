<!-- resources/views/mi-vista.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Desde el Controlador</title>
</head>
<body>
    <h1>Bienvenido {{$nombre }}</h1>
    <ul>
    @foreach($cursos as $curso)
    <li>{{ $curso }}</li>
    @endforeach
</ul>
</body>
</html>