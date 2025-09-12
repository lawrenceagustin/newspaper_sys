<?php
// Notification.php
require_once 'Database.php';

class Notification extends Database {

    public function addNotification($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return (bool) $this->executeNonQuery($sql, [$user_id, $message]);
    }

    public function getUserNotifications($user_id) {
        $sql = "SELECT notification_id, message, created_at, related_request_id AS request_id
                FROM notifications
                WHERE user_id = ?
                ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }
    
    public function markAsRead($notification_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE notification_id = ?";
        return $this->executeNonQuery($sql, [$notification_id]);
    }

    public function countUnread($user_id) {
        $sql = "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0";
        $row = $this->executeQuerySingle($sql, [$user_id]);
        return $row ? intval($row['cnt']) : 0;
    }

    public function deleteNotificationByRequest($request_id, $user_id) {
        $sql = "DELETE FROM notifications WHERE user_id = ? AND related_request_id = ?";
        return $this->executeNonQuery($sql, [$user_id, $request_id]);
    } 
    
    public function deleteNotification($notification_id, $user_id) {
        $sql = "DELETE FROM notifications WHERE notification_id = ? AND user_id = ?";
        return $this->executeNonQuery($sql, [$notification_id, $user_id]);
}
    
}
