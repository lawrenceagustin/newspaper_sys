<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}
if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}
$categories = $articleObj->getAllCategories();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { font-family: "Georgia", serif; }
  </style>
</head>
<body class="text-gray-900 min-h-screen flex flex-col bg-gray-50">
  <?php include 'includes/navbar.php'; ?>
  <div class="flex-1">
    <div class="max-w-3xl mx-auto px-4 py-10">
      <!-- Header -->
      <div class="text-center border-b border-gray-300 pb-6 mb-10">
        <div class="text-4xl md:text-5xl font-bold">Manage Categories</div>
        <p class="mt-3 text-gray-600">Add, update, or delete article categories</p>
      </div>

      <!-- Add category -->
      <form action="core/handleForms.php" method="POST" class="flex gap-2 mb-10">
        <input type="text" name="name" placeholder="New Category" class="flex-1 border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-black" required>
        <button type="submit" name="addCategoryBtn" class="px-6 py-2 bg-black text-white font-semibold rounded hover:bg-gray-800 transition">Add</button>
      </form>

      <!-- Category list -->
      <div class="space-y-6">
        <?php foreach ($categories as $cat): ?>
          <div class="border border-gray-200 rounded-lg bg-white shadow-sm p-6 transition hover:shadow-md">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div>
                <div class="text-lg font-semibold"><?php echo htmlspecialchars($cat['name']); ?></div>
              </div>
              <div class="flex flex-col sm:flex-row gap-3">
                <!-- Edit -->
                <form action="core/handleForms.php" method="POST" class="flex gap-2">
                  <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                  <input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" class="border border-gray-300 px-3 py-1 rounded focus:ring-2 focus:ring-blue-500">
                  <button type="submit" name="editCategoryBtn" class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700 transition">Update</button>
                </form>
                <!-- Delete -->
                <form action="core/handleForms.php" method="POST" onsubmit="return confirm('Delete this category?');">
                  <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                  <button type="submit" name="deleteCategoryBtn" class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700 transition">Delete</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</body>
</html>
