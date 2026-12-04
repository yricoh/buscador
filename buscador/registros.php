<?php

    include 'conexion.php';

    mysqli_query($conexion, "INSERT INTO registros(nombre,mail,genero) VALUES ('$_REQUEST[nombre]','$_REQUEST[mail]','$_REQUEST[genero]')") or die("Atención: Problema en select " . mysqli_error($conexion));

    mysqli_close($conexion);

    echo '<script>
        alert("Respuestas registradas correctamente");
        window.location.href="indexbuscador.html";
    </script>';

    
?>