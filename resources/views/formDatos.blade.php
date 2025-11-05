<!DOCTYPE html>
<html>
    <title> Formulario con varios elementos </title>
    <head>
</head>
<body>

    <form method="POST" action="">
    @csrf
    <label>Nombre:</label>
    <input type="TEXT" name="nombre"><br><br>
    <label> Sintoma:</label>
    <textarea name="sintoma"></textarea><<br><br>
    <label> Pais </label>
    <select name="pais">
        <option value="mexico">México</option>
        <option value="brasil">Brasil</option>
        <option value="argentina">Argentina</option>
</select><br><br>
<label> sexo </label>
<input type="radio" name="genero" value="masculino">Masculino<br>
<input type="radio" name="genero" value="femenino">Femenico<br>
<br><br>
<label>
</form>
</body>
</html>