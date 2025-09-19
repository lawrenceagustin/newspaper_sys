<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: ../login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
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
      background-color: #fdfdfd;
    }
  </style>
</head>
<body class="text-gray-900 min-h-screen flex flex-col">
  <?php include 'includes/navbar.php'; ?>

  <main class="flex-1 max-w-5xl mx-auto px-4 py-10">
    
    <div class="text-center border-b border-gray-300 pb-6 mb-10">
      <h1 class="text-5xl md:text-6xl font-bold leading-tight tracking-tight">
        Hello, <span class="italic"><?php echo $_SESSION['username']; ?></span>
      </h1>
      <p class="mt-4 text-lg text-gray-600">Your voice matters — share your story with the world.</p>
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
          name="insertWriterArticleBtn"
          class="px-6 py-3 bg-black text-white font-semibold uppercase tracking-wide hover:bg-gray-800 transition">
          Publish
        </button>
      </form>
    </section>

    <section class="space-y-12">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $index => $article) { ?>
          <div class="bg-white border border-gray-300 shadow-sm rounded-lg overflow-hidden cursor-pointer hover:shadow-md transition-shadow" 
               onclick="openModal(<?php echo $index; ?>)">
            <?php if (!empty($article['image_path'])): ?>
              <img src="<?php echo $article['image_path']; ?>" 
                   alt="Article Image" 
                   class="w-full h-48 object-cover"
                   onerror="this.style.display='none'">
            <?php else: ?>
              <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-500">No Image</span>
              </div>
            <?php endif; ?>
            
            <div class="p-4">
              <h3 class="text-lg font-bold leading-snug mb-2 line-clamp-2"><?php echo $article['title']; ?></h3>
              
              <?php if ($article['is_admin'] == 1) { ?>
                <div class="mb-2">
                  <span class="inline-block px-2 py-1 text-xs font-semibold uppercase tracking-wider bg-black text-white">
                    Editorial
                  </span>
                </div>
              <?php } ?>

              <?php if (!empty($article['category_name'])): ?>
                <div class="mb-2">
                  <span class="inline-block px-2 py-1 rounded bg-gray-600 text-white text-xs font-semibold">
                    <?= htmlspecialchars($article['category_name']) ?>
                  </span>
                </div>
              <?php endif; ?>


              <div class="text-sm text-gray-500 mb-2">
                By <span class="font-semibold text-gray-800"><?php echo $article['username'] ?></span>
              </div>
              
              <div class="text-sm text-gray-500 mb-3">
                <time><?php echo date("F j, Y", strtotime($article['created_at'])); ?></time>
              </div>
              
              <p class="text-sm text-gray-700 line-clamp-3">
                <?php echo substr($article['content'], 0, 150) . (strlen($article['content']) > 150 ? '...' : ''); ?>
              </p>
              
              <div class="mt-3 text-sm text-blue-600 font-medium">
                Read More →
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

    <div id="articleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
      <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
          <h2 class="text-2xl font-bold">Article Details</h2>
          <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>
        <div class="p-6">
          <div id="modalContent">
          </div>
        </div>
      </div>
    </div>

    <script>
      const articles = <?php echo json_encode($articles); ?>;
      
      function openModal(index) {
        const article = articles[index];
        const modal = document.getElementById('articleModal');
        const content = document.getElementById('modalContent');
        
        let imageHtml = '';
        if (article.image_path) {
          imageHtml = `
            <div class="mb-6">
              <img src="writer/${article.image_path}" 
                   alt="Article Image" 
                   class="w-full rounded-lg shadow-md"
                   onerror="this.style.display='none'">
            </div>
          `;
        }
        
        content.innerHTML = `
          <h1 class="text-4xl font-bold leading-tight mb-4">${article.title}</h1>
          
          ${article.is_admin == 1 ? `
            <div class="mb-4">
              <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider bg-black text-white">
                Editorial
              </span>
            </div>
          ` : ''}
          
          <div class="text-sm text-gray-500 mb-6">
            By <span class="font-semibold text-gray-800">${article.username}</span> · 
            <time>${new Date(article.created_at).toLocaleDateString('en-US', { 
              year: 'numeric', 
              month: 'long', 
              day: 'numeric' 
            })}</time>
          </div>
          
          ${imageHtml}
          
          <div class="prose prose-lg max-w-none">
            <p class="text-lg leading-relaxed text-gray-800 whitespace-pre-wrap">${article.content}</p>
          </div>
        `;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }

      function closeModal() {
        const modal = document.getElementById('articleModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
      }

      document.getElementById('articleModal').addEventListener('click', function(e) {
        if (e.target === this) {
          closeModal();
        }
      });

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          closeModal();
        }
      });
    </script>
  </main>
</body>
</html>
