<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        GetPosts($db);
        break;
    case 'POST':
        break;
    default:
        header('Allow: GET, POST, PUT, DELETE');
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function GetPosts($db)
{
    // Get the next five blog posts from the database.
    $getPostsStmt = $db->prepare('
        SELECT * 
        FROM blog_posts 
        ORDER BY posted_at DESC
        LIMIT 5 OFFSET :offset
    ');
    $totalPostsStmt = $db->query('
        SELECT COUNT(*)
        FROM blog_posts
    ');
    $totalPosts = $totalPostsStmt->fetchColumn();
    $maxPage = max(0, (int) ceil($totalPosts / 5) - 1);
    $currentPage = max(0, min($maxPage, (int) ($_COOKIE['blogPage'] ?? 0)));
    $offset = $currentPage * 5;
    $getPostsStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $getPostsStmt->execute();
    $posts = $getPostsStmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($posts);
}
