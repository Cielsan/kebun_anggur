<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Tentang Kami</h1>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
            <div class="text-center mb-8">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-grapes text-green-700 text-4xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Kebun Anggur Indonesia</h2>
                <p class="text-gray-500">Budidaya Anggur Berkualitas Sejak 2015</p>
            </div>

            <div class="prose max-w-none text-gray-700 space-y-6">
                <p>Kebun Anggur Indonesia didirikan pada tahun 2015 dengan visi menjadi sumber terpercaya untuk segala kebutuhan budidaya anggur di Indonesia. Bermula dari ketertarikan terhadap buah anggur yang kaya akan nutrisi dan flavor yang unik, kami berkomitmen untuk memperkenalkan dan mengembangkan cultivo anggur di Indonesia.</p>

                <h3 class="text-xl font-bold text-gray-800 mt-8 mb-4">Visi Kami</h3>
                <p>Menjadi pelaku utama dalam pengembangan budidaya anggur di Indonesia, memperkenalkan berbagai varietas unggul yang cocok untuk iklim tropis, dan memberdayakan masyarakat untuk dapat menghasilkan buah anggur berkualitas tinggi secara mandiri.</p>

                <h3 class="text-xl font-bold text-gray-800 mt-8 mb-4">Misi Kami</h3>
                <ul class="list-disc pl-6 space-y-2">
                    <li>MenyediakanBibit anggur import berkualitas tinggi yang sudah diadaptasi untuk iklim Indonesia</li>
                    <li>Memberikan layanan perawatan profesional oleh tenaga ahli berpengalaman</li>
                    <li>Mengadakan pelatihan dan edukasi untuk meningkatkan skill masyarakat dalam budidaya anggur</li>
                    <li>Menyediakan produk pendukung seperti media tanam dan pupuk khusus anggur</li>
                </ul>

                <h3 class="text-xl font-bold text-gray-800 mt-8 mb-4">Keunggulan Kami</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-seedling text-white"></i>
                            </div>
                            <h4 class="font-bold text-gray-800">Bibit Unggul</h4>
                        </div>
                        <p class="text-gray-600 text-sm">Bibit import yang sudah diadaptasi dan diuji coba cocok untuk iklim tropis Indonesia.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <h4 class="font-bold text-gray-800">Tim Profesional</h4>
                        </div>
                        <p class="text-gray-600 text-sm">Didukung oleh tim ahli dengan pengalaman bertahun-tahun dalam budidaya anggur.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-hand-holding-heart text-white"></i>
                            </div>
                            <h4 class="font-bold text-gray-800">Pelayanan Prima</h4>
                        </div>
                        <p class="text-gray-600 text-sm">Mengutamakan kepuasan pelanggan dengan konsultasi gratis dan layanan purna jual.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-award text-white"></i>
                            </div>
                            <h4 class="font-bold text-gray-800">Kualitas Terjamin</h4>
                        </div>
                        <p class="text-gray-600 text-sm">Setiap produk melewati quality control ketat sebelum dikirim ke pelanggan.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-green-700 text-white rounded-xl shadow-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Bergabung dengan Komunitas Kami</h2>
            <p class="text-green-100 mb-6">Dapatkan tips, informasi, dan update terbaru seputar budidaya anggur</p>
            <a href="pelatihan.php" class="bg-white text-green-700 px-8 py-3 rounded-lg font-bold hover:bg-green-50 transition inline-flex items-center gap-2">
                <i class="fas fa-graduation-cap"></i> Ikut Pelatihan
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
