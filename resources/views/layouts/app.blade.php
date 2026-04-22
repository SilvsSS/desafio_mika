<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }

        header {
            background: #222;
            color: white;
            padding: 16px 24px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 16px;
        }

        main {
            padding: 24px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        button, .btn {
            display: inline-block;
            padding: 10px 14px;
            background: #222;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-secondary {
            background: #666;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .error-list {
            background: #ffdede;
            color: #900;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .success {
            background: #dff0d8;
            color: #2d662d;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ url('/') }}">Início</a>
            <a href="{{ route('empreendimentos.index') }}">Empreendimentos</a>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>@yield('page_title')</h1>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-list">
                    <strong>Existem erros no formulário:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>