<?php
// Notification.php
require_once 'Database.php';

class Notification extends Database {

    /**
     * Add a notification for a user
     * @param int $user_id
     * @param string $message
     * @return bool
     */
    public function addNotification($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return (bool) $this->executeNonQuery($sql, [$user_id, $message]);
    }

    /**
     * Get notifications for a user (most recent first)
     * @param int $user_id
     * @return array
     */
    public function getUserNotifications($user_id) {
        $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead($notification_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE notification_id = ?";
        return $this->executeNonQuery($sql, [$notification_id]);
    }

    /**
     * Count unread notifications
     */
    public function countUnread($user_id) {
        $sql = "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0";
        $row = $this->executeQuerySingle($sql, [$user_id]);
        return $row ? intval($row['cnt']) : 0;
    }

    public function deleteNotification($notification_id, $user_id) {
        $sql = "DELETE FROM notifications WHERE notification_id = ? AND user_id = ?";
        return $this->executeNonQuery($sql, [$notification_id, $user_id]);
    }
    
}
