<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niwear Cloth - Streetwear Brand</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header class="cabecalho">
        <div class="conteiner cabecalho-conteiner">
            <div class="logotipo">
                <img src="Black Yellow Urban Clothing Brand Logo.png" alt="Niwear Cloth">
            </div>
            <nav class="menu-navegacao">
                <ul>
                    <li><a href="#">Masculino</a></li>
                    <li><a href="#">Feminino</a></li>
                    <li><a href="#">Acessórios</a></li>
                    <li><a href="#">Conjuntos</a></li>
                </ul>
            </nav>
            <div class="barra-recursos">
                <div class="campo-busca">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="PESQUISE POR MOLETONS...">
                </div>
                <div class="icones-usuario-carrinho">
                    <i class="fa-regular fa-user"></i>
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
            </div>
        </div>
    </header>

    <div class="banner-principal">
        <button class="seta-banner"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="seta-banner"><i class="fa-solid fa-chevron-right"></i></button>
    </div>

    <div class="conteiner">
        
        <h2 class="titulo-secao">Categorias</h2>
        <div class="grade-categorias">
            <a href="#" class="item-categoria">
                <div class="circulo-vermelho"></div>
                <span>Moletons</span>
            </a>
            <a href="#" class="item-categoria">
                <div class="circulo-vermelho"></div>
                <span>Calças</span>
            </a>
            <a href="#" class="item-categoria">
                <div class="circulo-vermelho"></div>
                <span>Camisetas</span>
            </a>
            <a href="#" class="item-categoria">
                <div class="circulo-vermelho"></div>
                <span>Tênis</span>
            </a>
            <a href="#" class="item-categoria">
                <div class="circulo-vermelho"></div>
                <span>Acessórios</span>
            </a>
        </div>

        <h2 class="titulo-secao">Destaques</h2>
        
        <div class="grade-produtos">
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 179,90</div>
            </div>
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 179,90</div>
            </div>
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 179,90</div>
            </div>
        </div>

        <hr>

        <div class="grade-produtos">
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 249,90</div>
            </div>
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 249,90</div>
            </div>
            <div class="cartao-produto">
                <div class="bloco-imagem-produto"></div>
                <div class="preco-produto">R$ 249,90</div>
            </div>
        </div>

        <div class="paginacao">
            <a href="#">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#">4</a>
            <a href="#">5</a>
            <span>...</span>
            <a href="#">50</a>
        </div>

        <hr>

        <div class="secao-newsletter">
            <h3>Cadastre para mais novidades!</h3>
            <form action="#" method="POST">
                <div class="grupo-formulario">
                    <input type="text" name="nome" placeholder="SEU NOME:" required>
                </div>
                <div class="grupo-formulario">
                    <input type="email" name="email" placeholder="EMAIL:" required>
                </div>
                <button type="submit" class="botao-enviar">CADASTRAR-SE</button>
            </form>
        </div>

        <hr>

        <footer class="rodape-site">
            <div class="icones-redes-sociais">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
            
            <p>TODOS OS DIREITOS RESERVADOS</p>
            <p>CNPJ: 12.345.678/1234-56 RUA XV DE NOVEMBRO, 123 CEP: 80020-310 - CURITIBA – PR.</p>
            <p>© NIWEAR 2026</p>
        </footer>

    </div>

</body>
                <style>
                @font-face {
            font-family: 'Higher';
            src: url('Higher.woff2') format('woff2'),
                 url('Higher.ttf') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @font-face {
            font-family: 'Salmon';
            src: url('Salmon.woff2') format('woff2'),
                 url('Salmon.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        body {
            background-color: #ffffff;
            color: #000000;
            font-family: sans-serif;
        }

        .conteiner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        hr {
            border: none;
            border-top: 1px solid #ccc;
            margin: 40px 0;
        }

        .cabecalho {
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 0;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 1000;
        }

        .cabecalho-conteiner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logotipo img {
            height: 50px;
            display: block;
        }

        .menu-navegacao ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        .menu-navegacao ul li a {
            text-decoration: none;
            color: #000;
            font-size: 14px;
            font-family: 'Salmon', sans-serif;
            font-weight: bold;
        }

        .barra-recursos {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .campo-busca {
            position: relative;
        }

        .campo-busca input {
            background-color: #cccccc;
            border: 1px solid #000;
            padding: 8px 12px 8px 35px;
            font-size: 12px;
            width: 220px;
            font-family: 'Salmon', sans-serif;
        }

        .campo-busca i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #333;
        }

        .icones-usuario-carrinho {
            display: flex;
            gap: 15px;
            font-size: 20px;
            cursor: pointer;
        }

        .banner-principal {
            background-color: #e0e0e0;
            background-image: linear-gradient(45deg, #f0f0f0 25%, transparent 25%), 
                              linear-gradient(-45deg, #f0f0f0 25%, transparent 25%), 
                              linear-gradient(45deg, transparent 75%, #f0f0f0 75%), 
                              linear-gradient(-45deg, transparent 75%, #f0f0f0 75%);
            background-size: 40px 40px;
            background-position: 0 0, 0 20px, 20px -20px, -20px 0px;
            height: 350px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            margin-bottom: 40px;
        }

        .seta-banner {
            background: none;
            border: none;
            font-size: 30px;
            color: #999;
            cursor: pointer;
            transition: color 0.2s;
        }
        .seta-banner:hover { color: #000; }

        .titulo-secao {
            text-align: center;
            font-family: 'Higher', 'Impact', sans-serif;
            font-size: 42px;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .grade-categorias {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }

        .item-categoria {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #000;
        }

        .circulo-vermelho {
            width: 100px;
            height: 100px;
            background-color: #ff0000;
            border-radius: 50%;
            transition: transform 0.2s;
        }

        .circulo-vermelho:hover {
            transform: scale(1.05);
        }

        .item-categoria span {
            font-family: 'Higher', 'Impact', sans-serif;
            font-size: 16px;
        }

        .grade-produtos {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 15px;
        }

        .cartao-produto {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bloco-imagem-produto {
            background-color: #ff0000;
            aspect-ratio: 3 / 4;
            width: 100%;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .bloco-imagem-produto:hover {
            opacity: 0.9;
        }

        .preco-produto {
            font-family: 'Salmon', sans-serif;
            font-size: 16px;
            font-weight: bold;
            color: #000;
            text-align: center;
        }

        .paginacao {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            font-size: 18px;
            margin: 30px 0;
            font-family: 'Salmon', sans-serif;
        }

        .paginacao a {
            text-decoration: none;
            color: #000;
        }

        .secao-newsletter {
            text-align: center;
            max-width: 500px;
            margin: 50px auto;
        }

        .secao-newsletter h3 {
            font-family: 'Higher', 'Impact', sans-serif;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .grupo-formulario {
            margin-bottom: 15px;
        }

        .grupo-formulario input {
            width: 100%;
            background-color: #cccccc;
            border: none;
            padding: 12px;
            font-size: 14px;
            color: #000;
            font-family: 'Salmon', sans-serif;
        }

        .botao-enviar {
            background-color: #ff0000;
            color: #fff;
            border: none;
            width: 60%;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 25px;
            margin-top: 10px;
            font-family: 'Higher', 'Impact', sans-serif;
            transition: background 0.2s;
        }

        .botao-enviar:hover {
            background-color: #cc0000;
        }

        .rodape-site {
            text-align: center;
            padding: 40px 0;
            font-size: 12px;
            line-height: 1.8;
            font-family: 'Salmon', sans-serif;
        }

        .icones-redes-sociais {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .icones-redes-sociais a {
            color: #000;
            transition: color 0.2s;
        }
        .icones-redes-sociais a:hover { color: #ff0000; } 

        @media (max-width: 768px) {
            .cabecalho-conteiner { flex-direction: column; gap: 15px; }
            .menu-navegacao ul { gap: 10px; }
            .grade-produtos { grid-template-columns: repeat(2, 1fr); }
            .grade-categorias { gap: 15px; }
            .circulo-vermelho { width: 75px; height: 75px; }
        }
</style>
</html>
