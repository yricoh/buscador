<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Buscar</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body style="background-color: rgb(205, 250, 250);">

        <header>

            <nav class="navbar navbar-expand navbar-light bg-primary">
                <div class="nav navbar-nav">
                    <a class="nav-item nav-link active" href="#" aria-current="page"
                        >Home <span class="visually-hidden">(current)</span></a
                    >
                    <a class="nav-item nav-link" href="#">Buscar</a>
                </div>
            </nav>
                        
            
        </header>

        <main>

            <h1 style="text-align: center;margin-top: 50px;">Búsqueda de usuario</h1>
            
            <div
                class="container"
                style="margin-top: 50px;margin-left: 700px;"
            >
                <div
                    class="card border-primary"
                    style="width: 500px;text-align: center;background-color: rgb(247, 247, 250);"
                >
                    <img class="card-img-top" src="img/iconolupa.png" alt="Title" style="width: 25%;"/>

                    <div class="card-body">
                             
                    <?php
                        include 'conexion.php';

                        $registros=mysqli_query($conexion, "SELECT nombre, genero FROM registros WHERE mail='$_REQUEST[mail]'") or die('Atención: Problemas en el select' . mysquli_error($conexion));
                    
                        if($reg = mysqli_fetch_array($registros)){
                            echo "<h3>" . "Nombre: " . $reg['nombre'] . "<h3>" . "<br>";
                            echo "<h3>" . "Género: " . $reg['genero'] . "<h3>" . "<br>";
                      
                        }else{
                            echo '<script>
                                alert("No se encontro el usaurio");
                                window.location.href="indexbuscar.html";
                                </script>';
                        }
                         mysqli_close($conexion);
                    ?>  

                    <a href="indexbuscar.html">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-arrow-bar-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M12.5 15a.5.5 0 0 1-.5-.5v-13a.5.5 0 0 1 1 0v13a.5.5 0 0 1-.5.5M10 8a.5.5 0 0 1-.5.5H3.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L3.707 7.5H9.5a.5.5 0 0 1 .5.5"/>
                        </svg>
                    </a>
                        
                    </div>
                </div>
            </div>

        </main>

        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>