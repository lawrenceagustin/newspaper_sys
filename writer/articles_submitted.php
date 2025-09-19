<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
  exit;
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: "Georgia", serif;
      background-color: #fafafa;
    }
  </style>
  <title>Writer Dashboard</title>
</head>
<body class="text-gray-900">
  <?php include 'includes/navbar.php'; ?>

  <div class="max-w-4xl mx-auto px-4 py-10">
    <section>
      <h2 class="text-2xl font-bold tracking-tight mb-6">Your Articles</h2>
      <p class="text-sm text-gray-600 mb-4">💡 Double click an article to edit it</p>

      <?php 
        $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); 
        $categories = $articleObj->getAllCategories(); // fetch all categories once
      ?>

      <!-- Article Submission Form -->
      <div class="bg-white border border-gray-300 shadow-sm rounded-xl p-6 mb-8">
        <h3 class="text-lg font-semibold mb-4">Submit New Article</h3>
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="space-y-3">
          <input type="file" name="image" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"/>
          <input type="text" name="title" placeholder="Article Title" required class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"/>
          <textarea name="description" placeholder="Write your article..." required class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"></textarea>

          <!-- CATEGORY DROPDOWN -->
          <select name="category_id" required class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black">
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat) { ?>
              <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php } ?>
          </select>

          <input type="submit" name="insertWriterArticleBtn" value="Submit" class="bg-green-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-green-700 transition">
        </form>
      </div>

      <!-- Your Articles -->
      <?php foreach ($articles as $article) { ?>
        <article class="articleCard bg-white border border-gray-300 shadow-sm rounded-xl p-6 mb-6 transition hover:shadow-md">
          <h3 class="text-xl font-bold mb-2"><?php echo $article['title']; ?></h3>

          <div class="text-sm text-gray-500 mb-2">
            <span class="font-medium"><?php echo $article['username']; ?></span> · 
            <time><?php echo $article['created_at']; ?></time>
          </div>

          <?php if (!empty($article['category_name'])): ?>
            <span class="inline-block px-2 py-1 rounded bg-gray-600 text-white text-xs font-semibold mb-2">
              <?= htmlspecialchars($article['category_name']) ?>
            </span>
          <?php endif; ?>

          <?php if ($article['is_active'] == 0) { ?>
            <p class="text-red-600 font-semibold">Status: PENDING</p>
          <?php } elseif ($article['is_active'] == 1) { ?>
            <p class="text-green-600 font-semibold">Status: ACTIVE</p>
          <?php } ?>

          <?php if (!empty($article['image_path'])): ?>
            <img src="<?php echo $article['image_path']; ?>" alt="Article Image" class="mt-3 rounded-md shadow-sm max-h-64 object-cover">
          <?php endif; ?>

          <p class="mt-3 text-gray-700 leading-relaxed"><?php echo $article['content']; ?></p>

          <form class="deleteArticleForm mt-4">
            <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
            <input type="submit" value="Delete" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-semibold cursor-pointer">
          </form>

          <div class="updateArticleForm hidden mt-6 border-t border-gray-200 pt-4">
            <h4 class="font-semibold mb-3">Edit Article</h4>
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="space-y-3">
              <input type="file" name="image" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black">
              <input type="text" name="title" value="<?php echo $article['title']; ?>" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black">
              <textarea name="description" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"><?php echo $article['content']; ?></textarea>

              <!-- CATEGORY DROPDOWN -->
              <select name="category_id" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black">
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat) { ?>
                  <option value="<?php echo $cat['category_id']; ?>" <?php if ($cat['category_id'] == $article['category_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                  </option>
                <?php } ?>
              </select>

              <input type="hidden" name="editor_id" value="<?php echo $_SESSION['user_id']; ?>">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">

              <input type="submit" name="editArticleBtn" value="Update" class="bg-black text-white px-6 py-2 rounded-md font-semibold hover:bg-gray-800 transition">
            </form>
          </div>
        </article>
      <?php } ?>
    </section>
    
    <!-- Other Writers' Articles -->
    <section class="mt-12">
      <h2 class="text-2xl font-bold tracking-tight mb-6">Other Writers’ Articles</h2>
      <?php 
        $allArticles = $articleObj->getAllArticles();
        foreach ($allArticles as $article) { 
          if ($article['author_id'] == $_SESSION['user_id']) continue; // skip your own
      ?>
        <article class="bg-white border border-gray-300 shadow-sm rounded-xl p-6 mb-6">
          <h3 class="text-xl font-bold mb-2"><?php echo $article['title']; ?></h3>

          <div class="text-sm text-gray-500 mb-2">
            <span class="font-medium"><?php echo $article['username']; ?></span> · 
            <time><?php echo $article['created_at']; ?></time>
          </div>

          <?php if (!empty($article['category_name'])): ?>
            <span class="inline-block px-2 py-1 rounded bg-gray-600 text-white text-xs font-semibold mb-2">
              <?= htmlspecialchars($article['category_name']) ?>
            </span>
          <?php endif; ?>

          <?php if (!empty($article['image_path'])): ?>
            <img src="<?php echo $article['image_path']; ?>" alt="Article Image" class="mt-3 rounded-md shadow-sm max-h-64 object-cover">
          <?php endif; ?>

          <p class="mt-3 text-gray-700 leading-relaxed">
            <?php echo substr($article['content'], 0, 150) . '...'; ?>
          </p>

          <form method="POST" action="request_edit.php" class="mt-4">
            <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold">
              Request Edit
            </button>
          </form>
        </article>
      <?php } ?>
    </section>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script>
    $(document).on('dblclick', '.articleCard', function () {
      $(this).find('.updateArticleForm').toggleClass('hidden');
    });

    $(document).on('submit', '.deleteArticleForm', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      };
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Deletion failed");
            }
          }
        });
      }
    });
  </script>
</body>
</html>
