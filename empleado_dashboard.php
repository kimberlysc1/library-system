<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$usuario_actual = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Empleado - Biblioteca</title>
    <link rel="stylesheet" href="../Proyecto1/css/menu.css">
</head>
<body>
    <div class="main-window">
        <!-- Menu lateral -->
        <div class="sidebar"> 
            <div class="menu-header">
                <img src="img/empresario.png" alt="Icono empleado" class="menu-icon">
                <h3>Empleado</h3>
            </div>
            
            <a href="prestamos/prestamos.php" class="menu-link">
                <div class="menu-item">
                    <img src="img/prestamos-libro.png" alt="Prestamos" class="menu-icon">
                    <span>Prestamos</span>
                </div>
            </a>


            <!-- Boton Cerrar sesión al fondo -->
            <div class="menu-item logout-button">
                <img src="img/cerrar-sesion.png" alt="Cerrar sesión" class="menu-icon">
                <a href="logout.php" class="button">Cerrar sesión</a>
            </div>
        </div>

        <!-- Area de contenido principal -->
        <div class="main-content">
            <div class="header">Sistema de Biblioteca</div>

            <div class="image-section"></div>

            <div class="content">
                <h2>Bienvenido al Panel de Empleado</h2>

                <div class="user-info">
                    Usuario: <strong><?php echo htmlspecialchars($usuario_actual); ?></strong>
                </div>
            </div>
        </div>
    </div>
</body>
</html>