<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <link rel="stylesheet" href="header.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="main.js"></script>
    <style>
        body {
            background-color: #F8FAFC;
            margin: 0;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class = "hero"> <! -- Cabeçalho da página -- >
    <div class ="titulo">
        <div class = "Tesquerda">
            <h1 class ="texto1" style = "font-size: 42px;">Mercado Profissional com Templates<br>Para cada Projeto</h1>
            <p class ="texto1" style = "margin-top: -15px; font-size: 18px;">Descobre templates profissionais para os teus projetos web.</p>
            <div class = "form">
            <form>
                <input type = "text" placeholder = "Procurar Templates" name = "procurar" class ="procurar">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i> Procurar
                </button>
            </form>
            </div>
        </div>
        <div></div> <! -- Espaço vazio para a imagem  -- >
    </div>
    </div>
    <div class="degrade"></div>
    <br>
    <br>
    <div class = "templates">
        <h1 class ="texto1">Descarregue templates ilimitados<br>feitos por diversos designers<br>e mantenha-se actualizado</h1>
        <p class ="texto1">O melhor lugar para encontrar templates profissionais</p>
        <a href =""><button class = "btn-templates">Descarregar Templates <i class="fa-solid fa-arrow-up-right-from-square"></i></button></a>
    </div>
    <br>
    <br>
    <div class = "recomendacoes">
        <h1 align="center" class ="texto2">Recomendações</h1>
        <p align="center" class ="texto2">Templates recomendados para si</p>
        <div class = "recomendacoes-container">
            <div class = "recomendacao">
                <img src = "imagens/template1.png" alt = "Template 1">
                <h2>Template 1</h2>
                <p>Descrição do Template 1</p>
                <a href = ""> <button>Ver Template</button></a>
            </div>
            <div class = "recomendacao">
                <img src = "imagens/template2.png" alt = "Template 2">
                <h2>Template 2</h2>
                <p>Descrição do Template 2</p>
                <a href = ""> <button>Ver Template</button></a>
            </div>
            <div class = "recomendacao">
                <img src = "imagens/template3.png" alt = "Template 3">
                <h2>Template 3</h2>
                <p>Descrição do Template 3</p>
                <a href = ""> <button>Ver Template</button></a>
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class = "Sobre-nós">  
        <div>   <!-- Espaço vazio para as imagens  -->
            <div></div>
            <div></div>
        </div> 
        <div>
            <h1 class = "texto2">Um dos melhores<br> mercados de templates</h1>
            <div>
                <div> </div>
                <div> </div>
                <div> </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class = "destaques"> <!-- por fazer -->
        <div>
            <h1></h1>
        </div>
        <div></div>
    </div>
</body>
</html>