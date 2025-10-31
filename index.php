<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD PHP + AJAX + MySQL</title>
<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="crud.js"></script>
</head>
<body>
<div class="container">
  <h2>Gestión de Personas</h2>

  <form id="form">
    <input type="hidden" id="id">
    <label>Nombre completo:</label>
    <input type="text" id="nombre" required>

    <label>Celular:</label>
  <input type="number" id="celular" required oninput="this.value = this.value.replace(/[^0-9]/g,'')">


    <label>Correo:</label>
    <input type="email" id="correo" required>

    <label>Género:</label>
    <div class="radio">
      <input type="radio" name="genero" value="Masculino" checked> Masculino
      <input type="radio" name="genero" value="Femenino"> Femenino
    </div>

    <label>País:</label>
    <input type="text" id="pais"required>

    <label>Ciudad:</label>
    <input type="text" id="ciudad"required>

    <button type="submit">Guardar</button>
  </form>

  <hr>

  <table id="tabla">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Celular</th>
        <th>Correo</th>
        <th>Género</th>
        <th>País</th>
        <th>Ciudad</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>
</body>
</html>