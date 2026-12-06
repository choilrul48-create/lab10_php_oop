<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
</head>

<body>
    <header>
        <h1>Aplikasi Modular PHP</h1>
    </header>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
            <!-- template/sidebar.php -->
            <nav>
                <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
                <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
            </nav>
            <!-- template/footer.php -->
        </main>
    </div>
    <footer>
        <p>Praktikum Pemrograman Web</p>
    </footer>
</body>

</html>