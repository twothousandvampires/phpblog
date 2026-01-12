<?php

$pdo = getDB();
$smarty = getSmarty();

$result = getCategoriesList($pdo);
$categories = [];
foreach($result as $row){
    $category_id = $row['category_id'];

    if(!array_key_exists($category_id, $categories)){
        $categories[$category_id]= [
            'name' => $row['category_name'],
            'description' => $row['category_description'],
            'articles' => []
        ];
    }

    if(count($categories[$category_id]['articles']) < 3){
        $categories[$category_id]['articles'][] = [
            'id' => $row['article_id'],
            'article_name' => $row['article_name'],
            'article_description' => $row['article_description'],
            'img_url' => $row['img_url'],
            'views' => $row['views'],
            'published_at' => $row['created_at']
        ];
    }
}

$smarty->assign('categories', $categories);
$smarty->display('main.tpl');