<?php
require_once 'includes/db.php';
include 'includes/header.php';

$article_id = $_GET['id'] ?? null;
$article = null;

if ($article_id) {
    $stmt = $pdo->prepare("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE a.id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch();
}

$categories = $pdo->query("SELECT * FROM categories WHERE type = 'article' ORDER BY name")->fetchAll();
$articles = $pdo->query("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.id DESC")->fetchAll();
?>

<div class="container mx-auto px-4 py-12">
    <?php if ($article): ?>
    <!-- Article Detail -->
    <article class="max-w-4xl mx-auto">
        <a href="artikel.php" class="inline-flex items-center text-green-700 hover:text-green-800 mb-6">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Artikel
        </a>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <?php if ($article['image_url']): ?>
            <img src="<?php echo htmlspecialchars($article['image_url']); ?>" alt="" class="w-full h-64 md:h-96 object-cover">
            <?php endif; ?>
            <div class="p-8">
                <span class="bg-green-100 text-green-700 text-xs px-4 py-1 rounded-full font-semibold">
                    <?php echo htmlspecialchars($article['category_name']); ?>
                </span>
                <h1 class="text-3xl font-bold text-gray-800 mt-4 mb-4"><?php echo htmlspecialchars($article['title']); ?></h1>
                <div class="flex items-center text-gray-500 text-sm mb-8 pb-8 border-b">
                    <span><i class="fas fa-user mr-2"></i> <?php echo htmlspecialchars($article['author']); ?></span>
                    <span class="mx-4">|</span>
                    <span><i class="fas fa-calendar mr-2"></i> <?php echo date('d M Y', strtotime($article['created_at'])); ?></span>
                </div>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
                </div>
            </div>
        </div>
    </article>
    <?php else: ?>
    <!-- Article List -->
    <div class="flex flex-col md:flex-row gap-8">
        <aside class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Kategori Artikel</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="artikel.php" class="block px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100 transition">Semua Artikel</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="artikel.php?category=<?php echo $cat['slug']; ?>" class="block px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100 transition">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <main class="flex-grow">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Artikel & Tips</h1>
                <p class="text-gray-600">Informasi seputar budidaya anggur</p>
            </div>

            <?php if (empty($articles)): ?>
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-newspaper text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-500 text-lg">Belum ada artikel.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($articles as $a): ?>
                    <a href="artikel.php?id=<?php echo $a['id']; ?>" class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all group">
                        <?php if ($a['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($a['image_url']); ?>" alt="" class="w-full h-40 object-cover group-hover:scale-105 transition-transform">
                        <?php endif; ?>
                        <div class="p-6">
                            <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
                                <?php echo htmlspecialchars($a['category_name']); ?>
                            </span>
                            <h3 class="text-lg font-bold text-gray-800 mt-3 mb-2 line-clamp-2 group-hover:text-green-700 transition">
                                <?php echo htmlspecialchars($a['title']); ?>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4"><?php echo htmlspecialchars($a['content']); ?></p>
                            <span class="text-green-700 font-semibold text-sm">
                                Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                            </span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
