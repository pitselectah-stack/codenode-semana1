<!DOCTYPE html>

<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="300">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>     
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        
        <h1>Selecciona tu pelicula favorita</h1>
        
    </header> 

    <main class="formulario">

        <h2>Rellena algunos datos y selecciona tu película favorita</h2>
        <section>
           
        <form action="index.php" method="post">
            <fieldset>
                <legend>Datos del usuario</legend>
                <label for="nombre">Nombre:</label><br>
                <input type="text" id="nombre" placeholder="escribe aqui tu nombre" name="nombre" required><br> 
                <label for="email">Email:</label><br>
                <input type="email" id="email" placeholder="escribe aqui tu email" name="email" required><br>
                <label for="pelis">Elige una pelicula:</label>
                    <select id="pelis" name="pelis" data-placeholder="elige tu peli favorita">
                            <option value="" ></option>
                            <option value="El padrino">El padrino</option>
                            <option value="El caballero de la noche">El caballero de la noche</option>
                            <option value="La lista de Schindler">La lista de Schindler</option>
                            <option value="Pulp Fiction">Pulp Fiction</option>
                     </select><br>
  <input type="submit" name="enviar"> 
  <input type="reset" name="borrar" value="Borrar">
                

            </fieldset>

        </form>
         
        </section>
         <?php 
                if(isset($_POST['enviar'])){

                $nombre = $_POST['nombre'];
                $email = $_POST['email'];
                $pelis = $_POST['pelis'];

                   if(empty($nombre) || empty($email) || empty($pelis)){
                    echo "<p class='error'>Rellena todos los campos</p>";       
                } else {
                    echo "<h3>Hola $nombre, tu email es $email y tu película favorita es $pelis</h3>";
                }
                }
                
         ?>
        
    </main>    
</body>

</html>