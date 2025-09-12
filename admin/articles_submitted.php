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
        <div class="text-4xl md:text-5xl font-bold">Your Submitted Articles</div>
        <p class="mt-3 text-gray-600">Double click an article to edit it</p>
      </div>
      <section class="border-y border-gray-300 py-8 mb-12">
      <h2 class="text-3xl font-bold mb-6">Submit a New Article</h2>
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="space-y-6">
        <div>
          <input 
            type="text" 
            name="title" 
            placeholder="Headline" 
            class="w-full border-0 border-b-2 border-gray-400 focus:border-black focus:ring-0 px-0 py-3 text-2xl font-semibold placeholder-gray-400"
          >
        </div>
        <div>
          <textarea 
            name="description" 
            rows="6" 
            placeholder="Write your article..." 
            class="w-full border border-gray-300 focus:border-black focus:ring-0 px-4 py-3 text-lg"
          ></textarea>
        </div>
        <div>
          <input 
            type="file" 
            name="article_image"
            accept="image/*"
            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0 file:text-sm file:font-semibold
                  file:bg-black file:text-white hover:file:bg-gray-800"
          >
        </div>
        <button 
          type="submit" 
          name="insertAdminArticleBtn"
          class="px-6 py-3 bg-black text-white font-semibold uppercase tracking-wide hover:bg-gray-800 transition">
          Publish
        </button>
      </form>
    </section>
      <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
      <?php foreach ($articles as $article) { ?>
        <div class="border border-gray-200 rounded-lg bg-white shadow-sm mb-8 articleCard transition hover:shadow-md">
          <div class="p-6">
            <h1 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($article['title']); ?></h1>
            <div class="text-sm text-gray-600 mb-2"><strong><?php echo htmlspecialchars($article['username']); ?></strong> · <?php echo htmlspecialchars($article['created_at']); ?></div>
            <p class="mt-2 text-gray-800 leading-relaxed"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            <form class="deleteArticleForm mt-6">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="px-4 py-2 bg-black text-white font-semibold rounded hover:bg-gray-800 transition adminDeleteArticleBtn cursor-pointer" value="Delete">
            </form>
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
          data:formData,
          success: function (data) {
            if (data && data.trim() === "success") {
              location.reload();
            }
            else{
              alert("Deletion failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>