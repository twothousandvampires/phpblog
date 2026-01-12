<?php

function getCategoriesList($pdo){
    $sql = "
        SELECT 
            c.id AS category_id,
            c.name AS category_name,
            c.description AS category_description,
            a.id AS article_id,
            a.name as article_name,
            a.text AS article_text,
            a.description AS article_description,
            a.img_url,
            a.views,
            a.created_at
        FROM categories c
        INNER JOIN article_category ac ON c.id = ac.category_id
        INNER JOIN articles a ON ac.article_id = a.id
        ORDER BY c.name, a.created_at DESC";

    return $pdo->query($sql)->fetchAll();
}

function getArticlesByCategoryId($pdo, $category_id, $per_page, $offset){
    $query = "SELECT a.* FROM articles a
            JOIN article_category ac ON a.id = ac.article_id
            WHERE ac.category_id = ?";

    $order_parts = [];

    if (isset($_GET['views']) && in_array(strtoupper($_GET['views']), ['ASC', 'DESC'])) {
        $dir = strtoupper($_GET['views']);
        $order_parts[] = "a.views {$dir}";
    }

    if (isset($_GET['created']) && in_array(strtoupper($_GET['created']), ['ASC', 'DESC'])) {
        $dir = strtoupper($_GET['created']);
        $order_parts[] = "a.created_at {$dir}";
    }

    if (!empty($order_parts)) {
        $order_str = " ORDER BY " . implode(', ', $order_parts);
        $query .= $order_str;
    }
            
    $query .=  " LIMIT ? OFFSET ?";

    $statement = $pdo->prepare($query);
    $statement->bindValue(1, $category_id, PDO::PARAM_INT);
    $statement->bindValue(2, $per_page, PDO::PARAM_INT);
    $statement->bindValue(3, $offset, PDO::PARAM_INT);
    $statement->execute();
    
    return $statement->fetchAll();
}

function getCategoryById($pdo, $category_id){
 
    $query = "SELECT * FROM categories WHERE id = ?";
    $statment = $pdo->prepare($query);
    $statment->execute([$category_id]);

    return $statment->fetch();
}

function getArticlesCount($pdo, $category_id){
    $query = "SELECT COUNT(*) FROM articles a
          JOIN article_category ac ON a.id = ac.article_id
          WHERE ac.category_id = ? ";

    $statment = $pdo->prepare($query);
    $statment->execute([$category_id]);
    return $statment->fetchColumn(0);
}

function getArticleById($pdo, $article_id){
    $query = "SELECT articles.*, article_category.category_id FROM articles
          LEFT JOIN article_category on articles.id = article_category.article_id
          WHERE id = ?";

    $statement = $pdo->prepare($query);
    $statement->execute([$article_id]);

    return $statement->fetch();
}

function getRandomArticlesByCategoryId($pdo, $category_id, $id){
    $query = "SELECT * FROM articles
             LEFT JOIN article_category on articles.id = article_category.article_id
             WHERE article_category.category_id = ?
             AND article_category.article_id != ?
             ORDER BY RAND()
             LIMIT 3";
    
    $statement = $pdo->prepare($query);
    $statement->execute([$category_id, $id]);
    return $statement->fetchAll();
}