<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: ../login.php");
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
  <style>
    body { font-family: "Georgia", serif; }
  </style>
</head>
<body class="text-gray-900 min-h-screen flex flex-col bg-gray-50">
  <?php include 'includes/navbar.php'; ?>
  <div class="flex-1 flex flex-col items-center justify-center">
    <div class="w-full max-w-3xl mx-auto px-4 py-10">
      <div class="text-center border-b border-gray-300 pb-6 mb-10">
        <div class="text-4xl md:text-5xl font-bold">Hello and welcome to the admin side, <span class="italic"><?php echo $_SESSION['username']; ?></span></div>
        <p class="mt-3 text-gray-600">Here are all the articles</p>
      </div>

      <div class="flex flex-col items-center">
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
        <?php foreach ($articles as $index => $article) { ?>
          <div class="bg-white border border-gray-300 shadow-sm rounded-lg overflow-hidden cursor-pointer hover:shadow-md transition-shadow" 
               onclick="openModal(<?php echo $index; ?>)">
            <?php if (!empty($article['image_path'])): ?>
              <img src="../writer/<?php echo htmlspecialchars($article['image_path']); ?>" 
                   alt="Article Image" 
                   class="w-full h-48 object-cover">
            <?php else: ?>
              <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-500">No Image</span>
              </div>
            <?php endif; ?>
            
            <div class="p-4">
              <h3 class="text-lg font-bold leading-snug mb-2 line-clamp-2"><?php echo htmlspecialchars($article['title']); ?></h3>
              
              <?php if (isset($article['is_admin']) && $article['is_admin'] == 1) { ?>
                <div class="mb-2">
                  <span class="inline-block px-2 py-1 text-xs font-semibold uppercase tracking-wider bg-teal-700 text-white rounded">
                    Editorial
                  </span>
                </div>
              <?php } ?>

              <div class="text-sm text-gray-500 mb-2">
                By <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($article['username']); ?></span>
              </div>
              
              <div class="text-sm text-gray-500 mb-3">
                <time><?php echo date("F j, Y", strtotime($article['created_at'])); ?></time>
              </div>
              
              <p class="text-sm text-gray-700 line-clamp-3">
                <?php echo substr(htmlspecialchars($article['content']), 0, 150) . (strlen($article['content']) > 150 ? '...' : ''); ?>
              </p>
              
              <div class="mt-3 text-sm text-teal-600 font-medium">
                Read More →
              </div>
            </div>
          </div>
        <?php } ?>
        </div>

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
                  <img src="../writer/${article.image_path}" 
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
                  <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider bg-teal-700 text-white rounded">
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
</body>
</html>