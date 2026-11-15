
<?php
$usuario = $_SESSION['usuario'] ?? 'A';
$nombreUsuario = $_SESSION['nombre'] ?? $usuario;
$rolUsuario = $_SESSION['rol'] ?? 'ADMINISTRADOR';

// Identificar automáticamente la página seleccionada
$paginaActual = basename($_GET['destino'] ?? 'dashboard.php');
?>

<div class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-brand">
        <img src="../img/logo1.png" class="logo" alt="SOFT-FIT">
    </div>

    <!-- PERFIL DEL ADMINISTRADOR -->
    <div class="sidebar-user">

        <div class="avatar-admin">
            <?php echo strtoupper(substr($usuario, 0, 1)); ?>
        </div>

        <h3>
            <?php echo htmlspecialchars($nombreUsuario); ?>
        </h3>

        <span class="badge-admin">
            <?php echo htmlspecialchars(strtoupper($rolUsuario)); ?>
        </span>

        <div class="user-status">
            <span class="status-dot"></span>
            En línea
        </div>

    </div>

    <!-- MENÚ -->
    <div class="sidebar-menu-container">

        <p class="menu-heading">MENÚ PRINCIPAL</p>

        <ul class="menu">

            <li>
                <a href="../loader.php?destino=pages/dashboard.php"
                   class="<?php echo $paginaActual == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/clientes.php"
                   class="<?php echo $paginaActual == 'clientes.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Clientes</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/membresias.php"
                   class="<?php echo $paginaActual == 'membresias.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-id-card"></i>
                    <span>Membresías</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/asignar_membresia.php"
                   class="<?php echo $paginaActual == 'asignar_membresia.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-check"></i>
                    <span>Asignar Membresía</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/progreso.php"
                   class="<?php echo $paginaActual == 'progreso.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Progreso</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/checkin.php"
                   class="<?php echo $paginaActual == 'checkin.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-door-open"></i>
                    <span>Check-In</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/productos.php"
                   class="<?php echo $paginaActual == 'productos.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bottle-water"></i>
                    <span>Productos</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/inventario.php"
                   class="<?php echo $paginaActual == 'inventario.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Inventario</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/pos.php"
                   class="<?php echo $paginaActual == 'pos.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cash-register"></i>
                    <span>POS</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/caja_control.php"
                   class="<?php echo $paginaActual == 'caja_control.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-sack-dollar"></i>
                    <span>Caja</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/ventas.php"
                   class="<?php echo $paginaActual == 'ventas.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Ventas</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/reportes.php"
                   class="<?php echo $paginaActual == 'reportes.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reportes</span>
                </a>
            </li>

            <li>
                <a href="../loader.php?destino=pages/ajustes.php"
                   class="<?php echo $paginaActual == 'ajustes.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-gear"></i>
                    <span>Ajustes</span>
                </a>
            </li>

            <li class="menu-logout">
                <a href="#" onclick="confirmLogout(); return false;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a>
            </li>

        </ul>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmLogout() {

    Swal.fire({
        title: "¿Cerrar sesión?",
        text: "Tu sesión se cerrará y tendrás que iniciar sesión nuevamente.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#e74c3c",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, salir",
        cancelButtonText: "Cancelar",
        background: "#11101A",
        color: "#FFFFFF"
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = "/logout.php";
        }

    });

}
</script>
