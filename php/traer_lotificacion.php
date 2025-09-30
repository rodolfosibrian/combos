<?PHP
    include 'conexion.php';
    $sql = "SELECT id, proyecto as valor FROM subdivisions order by proyecto";
    $stmt = $cnx->prepare($sql);
    $stmt->execute();

    $datos = $stmt->fetchAll();
    echo json_encode($datos);    
?>