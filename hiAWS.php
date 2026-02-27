<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarea 01 - Cloud Computing</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            text-align: center;
            padding: 50px;
        }
        .contenedor {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }
        h1 { color: #0052cc; }
        .s3-image {
            margin-top: 20px;
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            border: 2px dashed #ccc;
            padding: 10px;
        }
    </style>
</head>
<body>

    <div class="contenedor">
        <h1>¡Hola Mundo desde AWS EC2!</h1>
        <p><strong>Desarrollado por:</strong> Frank Meyli Yucra Condo</p>
        <p><strong>Institución:</strong> SENATI</p>
        <p>Esta es una aplicación web básica desplegada en una instancia Ubuntu Server utilizando Nginx.</p>
        
        <h3>Recurso cargado desde Amazon S3:</h3>
        <img src="https://hi-aws-s3.s3.sa-east-1.amazonaws.com/ChatGPT+Image+26+feb+2026%2C+11_36_33.png" alt="Aquí irá la imagen de S3" class="s3-image" id="imagen-nube">
    </div>

</body>
</html>