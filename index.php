<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <link rel="stylesheet" href="header.css" type="text/css">
    <script src="main.js"></script>
    <style>
        body {
            background-color: #F8FAFC;
            margin: 0;
        }
    </style>
</head>
<body>
    <div style = "background-color: #14213D;">
    <?php include 'header.php'; ?>
    <div class ="titulo">
        <div class = "Tesquerda">
            <h1 class ="titulo-texto">Mercado Profissional com Templates<br>Para cada Projeto</h1>
            <p class ="titulo-texto" style = "margin-top: -15px;">Descobre templates profissionais para os teus projetos web.</p>
            <form>
                <input type = "text" placeholder = "Procurar Templates" name = "procurar" class ="procurar">
                <input type = "submit" value = "Procurar" class = "submit" name = "submit">
            </form>
        </div>
        <div></div>
    </div>
    </div>
</body>
</html>