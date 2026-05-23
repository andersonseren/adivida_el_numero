<?php
session_start();

// Si no hay sesión activa, redirigir al inicio
if (!isset($_POST['nombre']) && !isset($_SESSION['nombre'])) {
    header("Location: index.php");
    exit();
}

// Iniciar nuevo juego
if (isset($_POST['nombre'])) {
    $_SESSION['nombre'] = htmlspecialchars($_POST['nombre']);
    $_SESSION['dificultad'] = (int)$_POST['dificultad'];
    $_SESSION['numero_secreto'] = rand(1, 100);
    $_SESSION['intentos'] = 0;
    $_SESSION['max_intentos'] = $_SESSION['dificultad'];
    $_SESSION['historico'] = [];
    $_SESSION['terminado'] = false;
    $_SESSION['mensaje'] = "🎉 ¡Juego iniciado! Adivina el número entre 1 y 100.";
}

$mensaje = $_SESSION['mensaje'] ?? "¡Intenta adivinar!";
$terminado = $_SESSION['terminado'] ?? false;
$acertado = false;

// Procesar intento
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['numero']) && !$terminado) {
    $numero = (int)$_POST['numero'];
    $secreto = $_SESSION['numero_secreto'];
    $_SESSION['intentos']++;
    $intentos_restantes = $_SESSION['max_intentos'] - $_SESSION['intentos'];

    if ($numero == $secreto) {
        $_SESSION['mensaje'] = "🎉 ¡FELICIDADES! Adivinaste el número {$secreto} en {$_SESSION['intentos']} intentos.";
        $_SESSION['terminado'] = true;
        $acertado = true;
        $mensaje = $_SESSION['mensaje'];
    } elseif ($numero < $secreto) {
        $_SESSION['mensaje'] = "📉 El número es MAYOR. Te quedan {$intentos_restantes} intentos.";
    } else {
        $_SESSION['mensaje'] = "📈 El número es MENOR. Te quedan {$intentos_restantes} intentos.";
    }

    // Guardar historial
    $_SESSION['historico'][] = $numero;
    $mensaje = $_SESSION['mensaje'];

    // Verificar si se acabaron los intentos
    if ($_SESSION['intentos'] >= $_SESSION['max_intentos'] && !$acertado) {
        $_SESSION['mensaje'] = "💀 ¡GAME OVER! El número era {$_SESSION['numero_secreto']}. Usa 'Nuevo juego' para intentarlo de nuevo.";
        $_SESSION['terminado'] = true;
        $mensaje = $_SESSION['mensaje'];
    }
}

$restantes = $_SESSION['max_intentos'] - $_SESSION['intentos'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>🎮 Jugando - Adivina el Número</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>🎯 Adivina el Número</h1>

        <div class="info">
            <p><strong>Jugador:</strong> <?php echo $_SESSION['nombre']; ?></p>
            <p><strong>Dificultad:</strong>
                <?php
                if ($_SESSION['max_intentos'] == 10) echo "Fácil (10 intentos)";
                elseif ($_SESSION['max_intentos'] == 7) echo "Medio (7 intentos)";
                else echo "Difícil (5 intentos)";
                ?>
            </p>
            <p><strong>Intentos usados:</strong> <?php echo $_SESSION['intentos']; ?> / <?php echo $_SESSION['max_intentos']; ?></p>
            <p><strong>Intentos restantes:</strong> <?php echo max(0, $restantes); ?></p>
        </div>

        <div class="message <?php echo $terminado ? 'game-over' : ''; ?>">
            <?php echo $mensaje; ?>
        </div>

        <?php if (!$terminado): ?>
            <form method="POST">
                <label>Ingresa tu número (1-100):</label>
                <input type="number" name="numero" min="1" max="100" required autofocus>
                <button type="submit">🔍 Adivinar</button>
            </form>
        <?php endif; ?>

        <div class="history">
            <h3>📜 Historial de intentos:</h3>
            <div class="numbers">
                <?php
                foreach ($_SESSION['historico'] as $intento) {
                    echo "<span class='badge'>{$intento}</span> ";
                }
                if (empty($_SESSION['historico'])) echo "<em>Ninguno aún</em>";
                ?>
            </div>
        </div>

        <div class="actions">
            <a href="game.php?reset=1" class="btn reset">🔄 Nuevo juego</a>
            <a href="logout.php" class="btn logout">🚪 Salir</a>
        </div>
    </div>
</body>

</html>

<?php
// Reset del juego
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>