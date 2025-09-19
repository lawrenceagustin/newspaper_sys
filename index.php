<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Georgia', serif;
    }
  </style>
</head>
<body class="bg-stone-50 text-gray-900">

  <header class="w-full border-b border-gray-300 bg-white text-gray-900">
    <div class="max-w-5xl mx-auto px-4">
      <div class="flex items-center justify-between h-20">
        <a href="#" class="mx-auto text-3xl font-bold italic tracking-tight font-serif">
          School Publication
        </a>
      </div>
      <?php
        $homeHref = "index.php";
        if (isset($_SESSION['user_id']) && isset($_SESSION['is_admin'])) {
          if ($_SESSION['is_admin']) {
            $homeHref = "admin/index.php";
          } else {
            $homeHref = "writer/index.php";
          }
        }
      ?>
      <nav class="flex justify-center gap-8 text-sm font-medium tracking-wide uppercase border-t border-gray-300 py-3">
        <a href="<?php echo $homeHref; ?>" class="hover:underline">Home</a>
        <a href="#latest-articles" class="hover:underline">Latest Articles</a>
        <a href="login.php" class="hover:underline">Login</a>   
      </nav>
    </div>
  </header>

  <main class="container mx-auto max-w-5xl px-4 py-10">
    <header class="text-center py-10">
      <h1 class="text-5xl md:text-6xl font-serif font-bold tracking-tight mb-4">The School News</h1>
      <p class="text-xl text-gray-700 font-serif italic">Your trusted source for campus news and stories.</p>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 my-8">
      <div class="bg-white p-6 shadow-md border-t-2 border-gray-900">
        <h2 class="text-3xl font-bold mb-4">Writer</h2>
        <p class="text-gray-700 leading-relaxed mb-4">
          Content writers craft compelling, engaging, and informative content that helps our publication communicate effectively, build brand authority, and attract readers.
        </p>
        <img src="https://images.unsplash.com/photo-1577900258307-26411733b430?q=80&w=1170&auto=format&fit=crop" 
             alt="A writer typing on a laptop" class="w-full h-48 object-cover mt-4 shadow-sm">
      </div>
      <div class="bg-white p-6 shadow-md border-t-2 border-gray-900">
        <h2 class="text-3xl font-bold mb-4">Admin</h2>
        <p class="text-gray-700 leading-relaxed mb-4">
          Admin writers are the highest-ranking editorial authority. They manage the entire editorial process and align all published material with the publication’s vision and strategy.
        </p>
        <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop" 
             alt="A person in a professional setting" class="w-full h-48 object-cover mt-4 shadow-sm">
      </div>
    </section>

    <section id="latest-articles" class="my-10">
      <h2 class="text-4xl font-bold text-center mb-8 border-b-2 border-gray-400 pb-4">Latest Articles</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $index => $article) { ?>
          <div class="bg-white border border-gray-300 shadow-sm rounded-lg overflow-hidden cursor-pointer hover:shadow-md transition-shadow" 
               onclick="openModal(<?php echo $index; ?>)">
            <?php if (!empty($article['image_path'])): ?>
              <img src="writer/<?php echo $article['image_path']; ?>" 
                   alt="Article Image" 
                   class="w-full h-48 object-cover">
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


          ${article.category_name ? `
              <div class="mb-4">
                <span class="inline-block px-2 py-1 text-xs font-semibold rounded" 
                      style="background-color: ${article.category_color || '#6B7280'}; color: white;">
                  ${article.category_name}
                </span>
              </div>
            ` : ''
          }
          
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