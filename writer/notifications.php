<?php
require_once 'classloader.php';
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$notifications = $notificationObj->getUserNotifications($user_id);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Notifications</title>
</head>
<body class="bg-gray-100 text-gray-900">
    <?php include 'includes/navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Notifications</h1>

        <?php if (empty($notifications)) { ?>
            <p class="text-gray-600">No notifications yet.</p>
        <?php } else { ?>
            <ul class="space-y-4">
                <?php foreach ($notifications as $notif) { ?>
                    <li class="bg-white border border-gray-300 rounded-lg shadow-sm p-4 flex justify-between items-center">
                        <div>
                            <p class="text-gray-800"><?= htmlspecialchars($notif['message']); ?></p>
                            <span class="text-xs text-gray-500"><?= $notif['created_at']; ?></span>
                        </div>
                        <div class="flex space-x-2">
                            <?php if (!empty($notif['request_id'])): ?>
                                <form class="respondEditForm" method="post">
                                    <input type="hidden" name="request_id" value="<?= $notif['request_id']; ?>">
                                    <button type="submit" name="response" value="accept" class="px-3 py-1 bg-green-500 text-white rounded">Accept</button>
                                    <button type="submit" name="response" value="reject" class="px-3 py-1 bg-red-500 text-white rounded">Reject</button>
                                </form>
                            <?php endif; ?>

                            <form class="deleteNotifForm" method="post">
                                <input type="hidden" name="notification_id" value="<?= $notif['notification_id']; ?>">
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </div>
</body>
</html>

<script>
$(document).on("submit", ".deleteNotifForm", function(e) {
    e.preventDefault();
    var formData = {
        notification_id: $(this).find("input[name='notification_id']").val(),
        deleteNotificationBtn: 1
    };
    if (confirm("Delete this notification?")) {
        $.post("./core/handleForms.php", formData, function(res) {
            if (res.trim() === "success") location.reload();
            else alert("Failed to delete notification.");
        });
    }
});

$(document).on("submit", ".respondEditForm", function(e) {
    e.preventDefault();
    var form = $(this);
    var request_id = form.find("input[name='request_id']").val();
    var response = form.find("button[type='submit']:focus").val();

    $.post("core/handleForms.php", {
        respond_edit_request: 1,
        request_id: request_id,
        response: response
    }, function(res) {
        if (res.trim() === "success") location.reload();
        else alert("Failed to send response.");
    });
});
</script>
