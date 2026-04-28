<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-4 text-center">Hubungi Kami</h1>
        <p class="text-gray-600 text-center mb-12">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Contact Info -->
            <div>
                <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-green-700"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Alamat</h3>
                                <p class="text-gray-600">Jl. Kebun Indah No. 123, Bandung, Jawa Barat 40123</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fab fa-whatsapp text-green-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">WhatsApp</h3>
                                <p class="text-gray-600">0812-3456-7890</p>
                                <p class="text-gray-500 text-sm">Senin - Sabtu, 08.00 - 17.00 WIB</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-green-700"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Email</h3>
                                <p class="text-gray-600">info@kebunanggur.com</p>
                                <p class="text-gray-500 text-sm">Kami merespons dalam 1x24 jam</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-green-700"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Jam Operasional</h3>
                                <p class="text-gray-600">Senin - Sabtu: 08.00 - 17.00 WIB</p>
                                <p class="text-gray-500 text-sm">Minggu: Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-green-100 rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-3">Ikuti Kami</h3>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>

                <form class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon / WhatsApp</label>
                        <input type="tel" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="08xxxxxxxxxx">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="email@contoh.com">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subjek</label>
                        <select class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
                            <option value="">Pilih subjek</option>
                            <option value="produk">Tanya Produk</option>
                            <option value="layanan">Tanya Layanan</option>
                            <option value="pelatihan">Tanya Pelatihan</option>
                            <option value="kerjasama">Kerjasama</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                        <textarea rows="4" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition shadow-lg flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        <!-- Map Placeholder -->
        <div class="mt-12 bg-gray-200 rounded-xl h-64 flex items-center justify-center">
            <div class="text-center text-gray-500">
                <i class="fas fa-map text-4xl mb-2"></i>
                <p>Lokasi kami di maps</p>
                <p class="text-sm">Jl. Kebun Indah No. 123, Bandung</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
