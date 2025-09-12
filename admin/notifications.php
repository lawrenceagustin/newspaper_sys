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

  <main class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-6">Notifications</h1>

    <?php if (empty($notifications)) { ?>
      <p class="text-gray-600">No notifications yet.</p>
    <?php } else { ?>
      <ul class="space-y-4">
        <?php foreach ($notifications as $notif) { ?>
          <li class="bg-white border border-gray-300 rounded-lg shadow-sm p-4 flex justify-between items-center">
            <div>
              <p class="text-gray-800"><?php echo htmlspecialchars($notif['message']); ?></p>
              <span class="text-xs text-gray-500"><?php echo $notif['created_at']; ?></span>
            </div>
            <form class="deleteNotifForm">
              <input type="hidden" name="notification_id" value="<?php echo $notif['notification_id']; ?>">
              <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
          </li>
        <?php } ?>
      </ul>
    <?php } ?>
  </main>
</body>
</html>
<script>
$(document).on("submit", ".deleteNotifForm", function(e){
  e.preventDefault();
  var formData = {
    notification_id: $(this).find("input[name='notification_id']").val(),
    deleteNotificationBtn: 1
  };
  if (confirm("Delete this notification?")) {
    $.post("core/handleForms.php", formData, function(response){
      if (response.trim() === "success") {
        location.reload();
      } else {
        alert("Failed to delete notification.");
      }
    });
  }
});
</script>
