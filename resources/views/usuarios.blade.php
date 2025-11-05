<!DOCTYPE html>
<html>
<head>
    <title>Formulario</title>
</head>
<body>
    <h1>Ingresa tus datos</h1>
    <form method="POST" action="{{ route('formulario.resultado') }}">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Género:</label>
        <select name="genero" required>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select><br><br>

        <label>Color favorito:</label>
        <input type="color" name="color"><br><br>

        <label>Fecha de nacimiento:</label>
        <input type="date" name="fecha" required><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
