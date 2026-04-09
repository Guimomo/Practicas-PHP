<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        .icon{
            width: 100px;
            height: 100px;
            border-radius: 100%;
            overflow: hidden;
            /* margin-right: 10px; */
        }

        .icon img{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile{
            display: flex;
            align-items: center;
            /* justify-content: center; */
            gap: 20px;
        }
    </style>
</head>
<body>
    <?php 
        $profile = [
            "nombre" => "Guillermo Garrido",
            "email" => "guillermo@gmail.com",
            "telefono" => "3100000000",
            "direccion" => "Calle 123 #45-06"
        ]
    ?>

    <main>
        <h2>Usuario</h2>

        <div class="profile">
            <div class="icon">
                <img src="./assets/image.png" alt="Descripción breve de la imagen">
            </div>
            <div class="info">                
                <p>Nombre: <?= $profile['nombre'] ?> </p>
                <p>Email: <?= $profile['email'] ?> </p>
                <p>Teléfono: <?= $profile['telefono'] ?> </p>
                <p>Dirección: <?= $profile['direccion'] ?> </p>
            </div>
        </div>

    </main>
</body>
</html>