<?php
//Este seria la conexión para permitir la comunicación con la base de datos
require 'conexion.php';

/* =========================
   GUARDAR RESERVA
========================= */
//Verificar si el formulario de reserva se fue enviado desde HTML
if (isset($_POST['confirmar'])) {

    $campo_id = (int) $_POST['campo'];
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['hora'];
    $duracion = (int) $_POST['duracion'];
    $hora_fin = date("H:i", strtotime("$hora_inicio + $duracion hours"));

    // COMPROBAR SOLAPAMIENTO
//Consulta con la base de datos para verificar si el campo ya esta reservado en ese horario
    $check = $pdo->prepare("
        SELECT COUNT(*) FROM reservas
        WHERE campo_id = ?
        AND fecha = ?
        AND (? < hora_fin AND ? > hora_inicio)
    ");
    $check->execute([$campo_id, $fecha, $hora_inicio, $hora_fin]);

    if ($check->fetchColumn() > 0) {
        $error = " HORARIO OCUPADO. SELECCIONA OTRA HORA.";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO reservas
            (campo_id, nombre, email, telefono, fecha, hora_inicio, hora_fin, duracion)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
//Aquí es donde se ven los datos ingresados por el usuario
        $stmt->execute([
            $campo_id,
            $_POST['nombre'],
            $_POST['email'],
            $_POST['telefono'],
            $fecha,
            $hora_inicio,
            $hora_fin,
            $duracion
        ]);

        $mensaje_exito = "RESERVA CONFIRMADA PARA " . strtoupper($_POST['nombre']);
    }
}

/* =========================
   ESTADO DE CAMPOS
========================= */
// Aquí es donde se determina si un campo esta ocupado o disponible en una fecha y hora determinada para que al usuario sea mas fácil elegir.

function obtener_estado($campo_id, $pdo, $fecha = null) {
    $fecha = $fecha ?? date('Y-m-d');
    $ahora = date('H:i');

    $stmt = $pdo->prepare("
        SELECT hora_fin
        FROM reservas
        WHERE campo_id = ?
        AND fecha = ?
        AND ? BETWEEN hora_inicio AND hora_fin
        LIMIT 1
    ");
    $stmt->execute([$campo_id, $fecha, $ahora]);
//Aquí es donde se calcula el tiempo que resta para que los campos estén libres esto es para que el cliente tenga una vista acerca de los campos que ya han sido reservados.

    if ($r = $stmt->fetch()) {
        $restante = round((strtotime($r['hora_fin']) - strtotime($ahora)) / 60);
        return ['ocupado' => true, 'libre_en' => $restante];
    }

    return ['ocupado' => false];
}

/* =========================
   RESERVAS
========================= */
$stmt = $pdo->query("
    SELECT campo_id AS campo, fecha, hora_inicio AS hora, hora_fin AS fin
    FROM reservas
");
$reservas_js = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
 
//Este seria el puente para conectarse al servidor de la base de datos
<?php
$host = "127.0.0.1";
$db = "campo";
$user = "phpuser";
$pass = "Password123,";
 
//Se crea la conexión entre PHP y la base de datos
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}    

