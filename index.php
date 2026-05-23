<?php
session_start();
// Destruir sesión anterior si existe
session_destroy();
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>🎮 Adivina el Número</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Adivina el Número</h1>
        <p>He pensado un número entre <strong>1 y 100</strong>. ¿Podrás adivinarlo?</p>

        <form method="POST" action="game.php">
            <label>Ingresa tu nombre:</label>
            <input type="text" name="nombre" required placeholder="Ej: Seren">
            <label>Selecciona dificultad:</label>
            <select name="dificultad">
                <option value="10">Fácil (10 intentos)</option>
                <option value="7">Medio (7 intentos)</option>
                <option value="5">Difícil (5 intentos)</option>
            </select>
            <button type="submit">🎮 Comenzar Juego</button>
        </form>
    </div>
</body>

</html>