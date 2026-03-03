<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarea 01 - Cloud Computing</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            color: #fff;
            text-align: center;
            padding: 50px;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .contenedor {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            max-width: 600px;
            width: 100%;
        }
        h1 { color: #FF9900; }
        strong { color: #FF9900; }
        .s3-image {
            margin-top: 30px;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            border: none;
            padding: 0;
            transition: transform 0.3s ease;
        }
        .s3-image:hover {
            transform: scale(1.02);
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