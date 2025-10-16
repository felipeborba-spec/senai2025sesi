<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador Financeiro Pessoal</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <h1>Meu Gerenciador Financeiro</h1>
        <nav>
            <a href="/">Dashboard</a>
            <a href="/transacao/extrato">Extrato</a>
            </nav>
    </header>

    <main>
        <?php include $conteudo; ?>
    </main>

    <footer>
        <p>&copy; 2025 Desenvolvimento de Sistemas</p>
    </footer>
    <script src="/js/main.js"></script>
</body>
</html>