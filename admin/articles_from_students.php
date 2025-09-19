<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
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
      <div class="text-center border-b border-gray-300 pb-6 mb-10">
        <div class="text-4xl md:text-5xl font-bold">Articles from Students</div>
        <p class="mt-3 text-gray-600">Review, edit, activate, or delete student-submitted articles</p>
      </div>
      
      <div class="text-2xl font-semibold mb-6">Pending Articles</div>
      <?php $articles = $articleObj->getArticles(); ?>
      <?php foreach ($articles as $article) { ?>
        <div class="border border-gray-200 rounded-lg bg-white shadow-sm mb-8 articleCard transition hover:shadow-md">

          <div class="p-6">
            <h1 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($article['title']); ?></h1>
            <div class="text-sm text-gray-600 mb-2">
              <strong><?php echo htmlspecialchars($article['username']); ?></strong> · <?php echo htmlspecialchars($article['created_at']); ?>
            </div>  

            <?php if (!empty($article['category_name'])): ?>
              <span class="inline-block px-2 py-1 rounded bg-gray-600 text-white text-xs font-semibold mb-2">
                <?= htmlspecialchars($article['category_name']) ?>
              </span>
            <?php endif; ?>

            <?php if ($article['is_active'] == 0) { ?>
              <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded mb-2">Status: PENDING</span>
            <?php } ?>
            <?php if ($article['is_active'] == 1) { ?>
              <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mb-2">Status: ACTIVE</span>
            <?php } ?>
            <p class="mt-2 text-gray-800 leading-relaxed"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            
            <div class="flex flex-col md:flex-row md:items-center gap-4 mt-6">
              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <input type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded hover:bg-red-700 transition adminDeleteArticleBtn cursor-pointer" value="Delete">
              </form>
              <form class="updateArticleStatus flex items-center gap-2">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <select name="is_active" class="border border-gray-300 rounded px-2 py-1 is_active_select" article_id="<?php echo $article['article_id']; ?>">
                  <option value="">Set Status</option>
                  <option value="0" <?php if ($article['is_active'] == 0) echo 'selected'; ?>>Pending</option>
                  <option value="1" <?php if ($article['is_active'] == 1) echo 'selected'; ?>>Active</option>
                </select>
              </form>
            </div>
            <div class="updateArticleForm hidden mt-8">
              <h4 class="text-lg font-semibold mb-2">Edit the article</h4>
              <form action="core/handleForms.php" method="POST" class="space-y-4">
                <input type="text" class="w-full border border-gray-300 px-4 py-2 rounded" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                <textarea name="description" class="w-full border border-gray-300 px-4 py-2 rounded"><?php echo htmlspecialchars($article['content']); ?></textarea>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="px-6 py-2 bg-black text-white font-semibold rounded hover:bg-gray-800 transition cursor-pointer" name="editArticleBtn" value="Save Changes">
              </form>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
  <script>
    $('.articleCard').on('dblclick', function (event) {
      var updateArticleForm = $(this).find('.updateArticleForm');
      updateArticleForm.toggleClass('hidden');
    });

    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        adminDeleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data && data.trim() === "success") {
              location.reload();
            } else {
              alert("Deletion failed: " + data);
            }
          }
        })
      }
    });

    $('.is_active_select').on('change', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).attr('article_id'),
        status: $(this).val(),
        updateArticleVisibility: 1
      }

      if (formData.article_id != "" && formData.status != "") {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data) {
              location.reload();
            }
            else{
              alert("Visibility update failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>