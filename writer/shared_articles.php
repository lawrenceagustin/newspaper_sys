<?php
require_once 'classloader.php';
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$articleObj = new Article();
$user_id = $_SESSION['user_id'];
$articles = $articleObj->getSharedArticles($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shared Articles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Georgia", serif; background-color: #fafafa; }
    </style>
</head>
<body class="text-gray-900">
    <?php include 'includes/navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Articles Shared With You</h1>

        <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $art): ?>
                <div class="bg-white border border-gray-300 shadow-sm rounded-xl p-6 mb-6 articleCard transition hover:shadow-md">
                    <h2 class="text-xl font-bold mb-2"><?= htmlspecialchars($art['title']); ?></h2>
                    <?php if (!empty($art['image_path'])): ?>
                        <img src="<?= htmlspecialchars($art['image_path']); ?>" class="mt-3 rounded-md shadow-sm max-h-64 object-cover">
                    <?php endif; ?>
                    <p class="mt-3 text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars(substr($art['content'], 0, 200))); ?>...</p>

                    <div class="updateArticleForm hidden mt-6 border-t border-gray-200 pt-4">
                        <h4 class="font-semibold mb-3">Edit Article</h4>
                        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="space-y-3">
                            <input type="file" name="image" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"/>
                            <input type="text" name="title" value="<?= htmlspecialchars($art['title']); ?>" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"/>
                            <textarea name="description" class="w-full border border-gray-400 rounded-md px-3 py-2 focus:ring-2 focus:ring-black focus:border-black"><?= htmlspecialchars($art['content']); ?></textarea>
                            <input type="hidden" name="article_id" value="<?= $art['article_id']; ?>">
                            <input type="submit" name="editArticleBtn" value="Update" class="bg-black text-white px-6 py-2 rounded-md font-semibold hover:bg-gray-800 transition">
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-gray-600">No shared articles yet.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script>
        $('.articleCard').on('dblclick', function () {
            $(this).find('.updateArticleForm').toggleClass('hidden');
        });
    </script>
</body>
</html>
