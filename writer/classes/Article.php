<?php  
require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @return int The ID of the newly created article.
     */

    //NEW
    public function createArticle($title, $content, $author_id, $image_path = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, author_id, image_path, category_id, is_active) 
                VALUES (?, ?, ?, ?, ?, 0)";
        return $this->executeNonQuery($sql, [$title, $content, $author_id, $image_path, $category_id]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM articles JOIN school_publication_users ON articles.author_id = school_publication_users.user_id ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql);
    }

    public function getSharedArticles($user_id) {
        $sql = "SELECT a.article_id, a.title, a.content, a.image_path
                FROM shared_articles sa
                JOIN articles a ON sa.article_id = a.article_id
                WHERE sa.writer_id = ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function getActiveArticles($id = null) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.name AS category_name
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    public function getArticlesByUserID($user_id) {
        $sql = "
            SELECT a.*, c.name AS category_name, u.username
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.category_id
            LEFT JOIN school_publication_users u ON a.author_id = u.user_id
            WHERE a.author_id = ?
            ORDER BY a.created_at DESC
        ";
        return $this->executeQuery($sql, [$user_id]);
    }

    //NEW
    public function updateArticle($id, $title, $content, $category_id = null, $imagePath = null) {
        $params = [$title, $content, $category_id, $id];
        $sql = "UPDATE articles SET title = ?, content = ?, category_id = ?";

        if ($imagePath !== null) {
            $sql .= ", image_path = ?";
            $params = [$title, $content, $category_id, $imagePath, $id];
        }
        $sql .= " WHERE article_id = ?";
    return $this->executeNonQuery($sql, $params);
}

    public function updateArticleVisibility($id, $is_active) {
        $userModel = new User();
        if (!$userModel->isAdmin()) {
            return 0;
        }
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }

    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    public function getAllArticles() {
        $sql = "SELECT a.*, u.username, c.name AS category_name
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    public function requestEditAccess($article_id, $requester_id) {
        $sql = "INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)";
        $this->executeNonQuery($sql, [$article_id, $requester_id]);
        $request_id = $this->getLastInsertId();
        $sql2 = "SELECT author_id, title FROM articles WHERE article_id = ?";
        $result = $this->executeQuery($sql2, [$article_id]);
    
        if (!empty($result)) {
            $author_id = $result[0]['author_id'];
            $title = $result[0]['title'];
            $message = "A writer requested edit access to your article: " . $title;
            $sql3 = "INSERT INTO notifications (user_id, message, related_request_id) VALUES (?, ?, ?)";
            $this->executeNonQuery($sql3, [$author_id, $message, $request_id]);
        }
        return $request_id;
    }
    
    public function respondToEditRequest($request_id, $author_id, $response) {
        $sql = "SELECT * FROM edit_requests WHERE request_id = ?";
        $request = $this->executeQuery($sql, [$request_id]);
    
        if (empty($request)) return false;
    
        $article_id   = $request[0]['article_id'];
        $requester_id = $request[0]['requester_id'];
    
        if ($response === 'accept') {
            $sql2 = "INSERT INTO shared_articles (article_id, writer_id) VALUES (?, ?)";
            $this->executeNonQuery($sql2, [$article_id, $requester_id]);
        
            $message = "Your edit request for Article #$article_id has been accepted.";
            $sql3 = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
            $this->executeNonQuery($sql3, [$requester_id, $message]);
        }
         else {
            $message = "Your edit request for Article #$article_id has been rejected.";
            $sql4 = "INSERT INTO notifications (user_id, message, related_request_id) VALUES (?, ?, ?)";
            $this->executeNonQuery($sql4, [$requester_id, $message, $request_id]);
        }
        $sql5 = "DELETE FROM edit_requests WHERE request_id = ?";
        $this->executeNonQuery($sql5, [$request_id]);
    
        return true;
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }



}
?>