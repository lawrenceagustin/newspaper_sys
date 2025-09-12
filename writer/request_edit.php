<?php
require_once 'classloader.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = intval($_POST['article_id']);
    $requester_id = $_SESSION['user_id'];

    if ($articleObj->requestEditAccess($article_id, $requester_id)) {
        header("Location: articles_submitted.php?success=RequestSent");
        exit;
    } else {
        header("Location: articles_submitted.php?error=RequestFailed");
        exit;
    }
}
