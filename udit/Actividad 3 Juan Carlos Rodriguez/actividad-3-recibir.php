<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="actividad-3-estilo.css">
    <style>
    * {
	box-sizing: border-box;
	}
	body {
		font-family: 'Segoe UI', sans-serif;
		max-width: 800px;
		margin: 40px auto;
		padding: 20px;
		background: #fafafa;
	}
    </style>
<?php
print ('<div class="correo">' . '<div class="cliente">Cliente: ' . ($_POST['nombre']) . ' &lt;' . ($_POST['email']) . '&gt;' . '</div>' . '<div class="asunto">Asunto: ' . ($_POST['asunto']) . '</div>' . '<div class="mensaje">' . ($_POST['comentario']) . '</div>' . '</div>' );
?>




