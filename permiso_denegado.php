<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso denegado</title>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: 'error',
    title: 'Acceso denegado',
    html: '<b>No tienes permisos</b> para acceder a esta sección.<br>Consulta al administrador.',
    confirmButtonText: 'Ir al dashboard',
    confirmButtonColor: '#d33',
    allowOutsideClick: false,
    allowEscapeKey: false
}).then(() => {
    window.location.href = 'dashboard.php';
});
</script>

</body>
</html>
