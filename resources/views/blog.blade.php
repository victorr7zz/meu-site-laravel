<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diário de Viagens</title>
    <link href="" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Montserrat',sans-serif; background:#f5f7fb; color:#222; text-align:center; }

        header {
            background:#1c3d6d;
            color:#fff;
            padding:50px 0 70px;
        }
        header img {
            width:120px;
            border-radius:50%;
            margin-bottom:10px;
            align: center;
        }
        header h1 {
            font-size:2.4rem;
            font-weight:700;
        }
        header p {
            font-size:1rem;
            color:#cdd7f0;
            margin-top:10px;
        }

        main {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
            padding:60px;
            max-width:1100px;
            margin:auto;
        }

        .card {
            background:#fff;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 4px 8px rgba(0,0,0,0.1);
            transition:transform 0.3s, box-shadow 0.3s;
            text-decoration:none;
            color:#000;
        }
        .card:hover {
            transform:scale(1.05);
            box-shadow:0 6px 15px rgba(0,0,0,0.15);
        }
        .card img {
            width:100%;
            height:200px;
            object-fit:cover;
        }
        .card h2 {
            padding:15px;
            font-size:1.3rem;
            background:#f5f5f5;
        }

        footer {
            background:#1c3d6d;
            color:white;
            padding:20px;
            margin-top:50px;
        }
    </style>
</head>
<body>
    <header>
        <img src="{{ asset('img/logo.png') }}" alt="Logo do Blog">
        <h1>Diário de Viagens</h1>
        <p>Explorando o mundo um país de cada vez</p>
    </header>

    <main>
        <a href="/australia" class="card">
            <img src="{{ asset('img/principalAu.jpg') }}" alt="Austrália">
            <h2>Austrália</h2>
        </a>

        <a href="/massachusetts" class="card">
            <img src="{{ asset('img/principalM.jpg') }}" alt="Massachusetts">
            <h2>Massachusetts</h2>
        </a>

        <a href="/canada" class="card">
            <img src="{{ asset('img/principalA.webp') }}" alt="Canadá">
            <h2>Canadá</h2>
        </a>

        <a href="/inglaterra" class="card">
            <img src="{{ asset('img/principali.webp') }}" alt="Inglaterra">
            <h2>Inglaterra</h2>
        </a>
    </main>

    <footer>
        <p>© 2025 Diário de Viagens — por Victor Gabriel</p>
    </footer>
</body>
</html>
