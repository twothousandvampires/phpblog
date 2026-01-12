<?php

$pdo = getDB();
$smarty = getSmarty();

$category_id = $_GET['id'];
$page = $_GET['page'] ?? 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;

$articles = getArticlesByCategoryId($pdo, $category_id, $per_page, $offset);
$category = getCategoryById($pdo, $category_id);
$total = getArticlesCount($pdo, $category_id);

$prev_url = null;
$next_url = null;

if($page > 1){
    $prev_url = '?' . http_build_query(array_merge($_GET, ['page' => $page - 1]));
}
if($total > $per_page * $page){
    $next_url = '?' . http_build_query(array_merge($_GET, ['page' => $page + 1]));
}

$smarty->assign('page', $page);
$smarty->assign('total', $total);
$smarty->assign('next_url', $next_url);
$smarty->assign('prev_url', $prev_url);
$smarty->assign('articles', $articles);
$smarty->assign('category', $category);

$smarty->display('category.tpl');