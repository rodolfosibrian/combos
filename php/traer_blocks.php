<?PHP
    include 'conexion.php';
    $lotificacion = $_POST['lotificacion'];
    $sql = "SELECT id, name as valor, subdivision_id FROM blocks where subdivision_id = ? order by name";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$lotificacion]);

    $datos = $stmt->fetchAll();
    echo json_encode($datos);    
?>