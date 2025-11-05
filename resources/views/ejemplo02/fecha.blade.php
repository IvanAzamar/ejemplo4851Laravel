<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo Fecha</title>
</head>
<body>
    <h1>Selecciona una fecha</h1>
    <form method="POST" action="{{ route('fecha.procesar') }}">
        @csrf
        <label>Fecha:</label>
        <input type="date" name="fecha" required>
        <button type="submit">Enviar</button>

        @error('fecha')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </form>
</body>
</html>
