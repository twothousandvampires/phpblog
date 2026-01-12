<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title|default:'Simple Blog'}</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="container-header">
            <h1>{$header|default:'Simple Blog'}</h1>
            <nav>
                <a href="/">Main page</a>
            </nav>
        </div>
    </header>
    
    <main>
        {block name=content}{/block}
    </main>
    
    <footer>
        <div class="container">
            <p>&copy; {$smarty.now|date_format:'%Y'} Simple Blog.</p>
        </div>
    </footer>
</body>
</html>
