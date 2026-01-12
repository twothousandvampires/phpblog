<?php

function getSmarty() {
    static $smarty = null;
    
    if ($smarty === null) {
        $smarty = new Smarty();
        
        $smarty->setTemplateDir('../templates');
        $smarty->setCompileDir('../templates_c');
        $smarty->setCacheDir('../cache');
    
        $smarty->registerPlugin('modifier', 'http_build_query', function($data) {
            return http_build_query($data);
        });
        $smarty->registerPlugin("function", "array_merge", "array_merge");
    }
    
    return $smarty;
}

function getDB() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $config = require('../config.php');
            $db_config = $config['database'];
            
            $connection = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
            
            $pdo = new PDO(
                $connection,
                $db_config['db_user'],
                $db_config['db_password'],
                [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            throw $e;
        }
    }
    
    return $pdo;
}