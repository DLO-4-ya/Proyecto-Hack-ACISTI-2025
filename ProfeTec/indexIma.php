<?php

$servername = "localhost";   // Servidor (localhost si está en la misma máquina)
$username   = "root";        // Usuario de la BD
$password   = "";            // Contraseña del usuario
$dbname     = "profe_tec";     // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    echo "Conexión exitosa a la base de datos <br>";
    $sql="SELECT * FROM profes";
    $result= $conn->query($sql);

    $rows=array();
    while ($row = $result->fetch_assoc()){
        $rows[]=$row;
    
    }

    $jsonDatos = json_encode($rows, JSON_UNESCAPED_UNICODE);


    $conn->close();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("cboBusqueda");
    const resultados = document.getElementById("resultados");

    const BD = <?php echo $jsonDatos; ?>;

    input.addEventListener("keyup", () => {
        const valor = input.value.toLowerCase();
        resultados.innerHTML = "";

        const filtrados = BD.filter(item => 
            item.nombre.toLowerCase().includes(valor) || 
            item.materia_impartida.toLowerCase().includes(valor)
        );

        if(filtrados.length === 0) {
            resultados.innerHTML = "<p>No se encontraron resultados</p>";
        } else {
            filtrados.forEach(item => {
                const div = document.createElement("div");
                div.innerHTML = `<strong>${item.nombre}</strong> - ${item.materia_impartida}<br>${item.descripcion}`;
                div.style.borderBottom = "1px solid #ccc";
                div.style.padding = "5px 0";
                resultados.appendChild(div); 
            });
        }
        if (valor===null || valor==="") {
            resultados.innerHTML="";
        }
    });
});
</script>
      
</head>
<body>
    
<input type="text" name="txt" id="cboBusqueda">
<div id="resultados">

</div>

</body>
</html>