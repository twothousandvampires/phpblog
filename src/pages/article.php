<?php

$pdo = getDB();
$smarty = getSmarty();

$article_id = $_GET['id'];

$article = getArticleById($pdo, $article_id);
$same_articles = [];

if($article){
    $statement = $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?");
    $statement->execute([$article_id]);

    $same_articles = getRandomArticlesByCategoryId($pdo, $article['category_id'], $article['id']);
}

$smarty->assign('article', $article);
$smarty->assign('same_articles', $same_articles);

$smarty->display('article.tpl');