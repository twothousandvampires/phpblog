<?php

$pdo = new PDO(
        'mysql:host=mysql;dbname=' . getenv('DB_NAME'),
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );

$pdo->exec("DROP TABLE IF EXISTS article_category");
$pdo->exec("DROP TABLE IF EXISTS categories");
$pdo->exec("DROP TABLE IF EXISTS articles");

echo "tables was removed\n";

$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

echo "categories table was created \n";

$pdo->exec("
    CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        text TEXT,
        img_url VARCHAR(500),
        views INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

echo "articles table was created \n";

$pdo->exec("
    CREATE TABLE IF NOT EXISTS article_category (
        article_id INT NOT NULL,
        category_id INT NOT NULL,
        PRIMARY KEY (article_id, category_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

echo "article_category table was created \n";

$category_created_ids = [];
$category_create_count = 20;

for($i = 0; $i < $category_create_count; $i++){
    $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute(['Category ' . $i + 1, 
                    'Sed ut perspiciatis, unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, 
                    totam rem aperiam eaque ipsa, quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt, explicabo.'
    ]);
    $category_created_ids[] = $pdo->lastInsertId();
}

echo "caterories were created ". count($category_created_ids) . '\n';

$articles_created_ids = [];
$arctickes_created_count = 400;

for($i = 0; $i < $arctickes_created_count; $i++){
    $sql = "INSERT INTO articles (name, description, text, img_url) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'Lorem ipsum dolor sit amet.',
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur ut augue et arcu ornare pharetra.',
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur ut augue et arcu ornare pharetra. Morbi ut sodales odio. Sed aliquam ut risus efficitur iaculis.',
        'images/image' . mt_rand(1, 4) . '.png'
    ]);
    $articles_created_ids[] = $pdo->lastInsertId();
}

echo "articles were created ". count($articles_created_ids) . '\n';

foreach($articles_created_ids as $arcticle_id){
    $random_category_id = array_rand($category_created_ids);

    $sql = "INSERT INTO article_category (article_id, category_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([$arcticle_id, $random_category_id]);
}

echo "done";