<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel – Projeto Final</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Anton&family=Staatliches&family=Inter:wght@300;500;700&display=swap');

        body {
            margin: 0;
            background: #000;
            color: #fff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* Fundo com textura leve */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,0,0,0.25) 0%, rgba(0,0,0,0.9) 80%);
            z-index: -1;
            filter: blur(12px);
        }

        header {
            background: #0a0a0a;
            padding: 30px;
            text-align: center;
            color: #ff0000;
            border-bottom: 4px solid #ff0000;
            box-shadow: 0px 0px 25px rgba(255, 0, 0, 0.4);
            font-family: 'Anton', sans-serif;
            letter-spacing: 3px;
            font-size: 40px;
            text-shadow: 0 0 10px red;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 35px;
        }

        .card {
            background: #111;
            padding: 35px;
            border-radius: 10px;
            border: 2px solid #ff0000;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255,0,0,0.2);
        }

        /* efeito glitch */
        .card::before {
            content: "";
            position: absolute;
            top: -20%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: linear-gradient(45deg, rgba(255,0,0,0.08), rgba(0,0,0,0));
            transform: rotate(5deg);
            pointer-events: none;
        }

        .card:hover {
            transform: scale(1.06);
            border-color: #ff3333;
            box-shadow: 0 0 30px rgba(255,0,0,0.5);
        }

        .card h2 {
            font-family: 'Staatliches', sans-serif;
            font-size: 32px;
            margin-bottom: 5px;
            color: #ff1a1a;
            letter-spacing: 2px;
        }

        .card p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            padding: 12px 25px;
            background: #ff0000;
            color: #000;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
            letter-spacing: 1px;
            box-shadow: 0 0 10px red;
        }

        a:hover {
            background: #fff;
            color: #000;
            transform: scale(1.08);
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #777;
            font-size: 15px;
            font-family: 'Inter';
        }
    </style>
</head>

<body>

<header>
    PROJETO FINAL – PAINEL PRINCIPAL
</header>

<div class="container">

    <!-- CRUD 1 – Usuários -->
    <div class="card">
        <h2>USUÁRIOS</h2>
        <p>Gerencie todos os usuários do sistema.</p>
        <a href="../Crud 1/index.php">ACESSAR</a>
    </div>

    <!-- CRUD 2 – Reservas -->
    <div class="card">
        <h2>RESERVAS</h2>
        <p>Controle total das reservas cadastradas.</p>
        <a href="../Crud 2/index.php">ACESSAR</a>
    </div>

    <!-- CRUD 3 – Itens -->
    <div class="card">
        <h2>ITENS</h2>
        <p>Gerencie equipamentos, salas e outros recursos.</p>
        <a href="../Crud 3/index.php">ACESSAR</a>
    </div>

    <!-- CRUD 4 – Contém -->
    <div class="card">
        <h2>ASSOCIAÇÕES</h2>
        <p>Vincule reservas aos itens disponíveis.</p>
        <a href="../Crud 4/index.php">ACESSAR</a>
    </div>

</div>

<footer>
    Interface estilizada – Preto & Vermelho – Estética Underground
</footer>

</body>
</html>
