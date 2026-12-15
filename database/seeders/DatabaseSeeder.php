<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\News;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@rotio.id'],
            [
                'name' => 'Admin Roti\'O',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
                'password' => 'AdminRotio#2026',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@rotio.id'],
            [
                'name' => 'Editor Konten Roti\'O',
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
                'password' => 'EditorRotio#2026',
            ]
        );

        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => "Roti'O",
                'site_tagline' => 'PT Sebastian Citra Indonesia',
                'logo' => 'assets/images/logo.png',
                'address' => 'Jl. Semanan Raya No. 27, RT.4/RW.8, Semanan, Kec. Kalideres, Kota Jakarta Barat, DKI Jakarta 11850',
                'email' => 'karirrotio@gmail.com',
                'phone' => '0813-1899-9227',
                'whatsapp_url' => 'https://api.whatsapp.com/send?phone=6281318999227',
                'operational_hours' => '07.00 – 22.00 WIB',
                'instagram_url' => 'https://www.instagram.com/rotio.indonesia?utm_source=ig_web_button_share_sheet&avpt=ZDNlZDc0MzIxNw==',
                'tiktok_url' => 'https://www.tiktok.com/@rotio.indonesia',
                'website_url' => 'https://www.rotio.id',
                'announcement_text' => 'Fresh From The Oven! Menghadirkan kehangatan di 700+ gerai PT Sebastian Citra Indonesia.',
            ]
        );

        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Sebastian Citra Indonesia',
                'tagline' => 'Harum Kopinya Menggoda, Hangatnya Selalu Dinanti',
                'hero_title' => 'Harum Kopinya Menggoda, Hangatnya Selalu Dinanti.',
                'hero_subtitle' => 'Nikmati perpaduan sempurna crispy coffee crust beraroma kopi khas dengan kelembutan roti dan lelehan mentega gurih di dalamnya — dipanggang segar setiap jam untuk menemani setiap perjalanan Anda.',
                'purpose' => 'Menghadirkan sajian roti kopi panggang hangat dan aneka pastry serta minuman berkualitas tinggi yang halal, praktis dinikmati di perjalanan, dan terjangkau oleh seluruh lapisan masyarakat Indonesia.',
                'vision' => 'Menghadirkan roti dengan cita rasa khas ke seluruh pelosok dunia dan berbagi kenangan manis di setiap gigitannya.',
                'mission' => implode("\n", [
                    'Menyajikan rasa asli dan otentik dengan bahan-bahan berkualitas tinggi demi kepuasan pelanggan yang maksimal.',
                    'Memberikan pelayanan yang hangat, cepat, dan ramah kepada seluruh pelanggan di setiap gerai.',
                    'Menjunjung tinggi kelestarian lingkungan serta standar kehalalan dan keamanan pangan dengan menjalankan bisnis secara etis dan bertanggung jawab.',
                    'Meningkatkan kesejahteraan karyawan melalui lingkungan kerja yang aman, kolaboratif, dan terus berkembang.',
                    'Melakukan observasi berkelanjutan serta berinovasi pada varian produk dengan harga terjangkau agar tetap berdaya saing.',
                ]),
                'history' => "Roti'O merupakan merek jaringan bakery terkemuka di Indonesia yang berada di bawah naungan PT Sebastian Citra Indonesia, didirikan oleh Rifqy Muhammed dan mulai beroperasi secara resmi pada tanggal 23 Mei 2012.\n\nGerai pertama Roti'O dibuka di kawasan transportasi publik yang padat pengunjung, yaitu Stasiun Jakarta Kota. Pemilihan lokasi strategis dengan mobilitas tinggi—mulai dari stasiun kereta api, bandara udara, pusat perbelanjaan (mal), rumah sakit, hingga rest area—menjadi fondasi pertumbuhan pesat perusahaan.\n\nDikenal lewat produk ikonik Coffee Bun hangat dengan lapisan krim kopi renyah di luar dan lelehan mentega gurih di dalam, Roti'O kini telah berkembang menjadi lebih dari 700 gerai yang tersebar di lebih dari 110 kota di Indonesia serta didukung oleh lebih dari 2.000 karyawan.",
                'established_date' => '23 Mei 2012',
                'founder' => 'Rifqy Muhammed',
                'outlets_count' => '700+',
                'cities_count' => '110+',
                'employees_count' => '2.000+',
            ]
        );

        $categories = [
            [
                'name' => 'Inovasi Menu',
                'slug' => 'inovasi-menu',
                'description' => 'Peluncuran menu baru pastry, minuman Kopi\'O Series, dan dessert Roti\'O.',
            ],
            [
                'name' => 'Ekspansi Gerai',
                'slug' => 'ekspansi-gerai',
                'description' => 'Informasi pembukaan outlet baru di stasiun, bandara, dan pusat perbelanjaan.',
            ],
            [
                'name' => 'Promo & Event',
                'slug' => 'promo-event',
                'description' => 'Program promo spesial, bundling hemat, dan perayaan ulang tahun Roti\'O.',
            ],
            [
                'name' => 'Karier & Komunitas',
                'slug' => 'karier-komunitas',
                'description' => 'Kegiatan sosial perusahaan, CSR, serta informasi pengembangan SDM.',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $newsItems = [
            [
                'category_id' => $categoryModels['inovasi-menu']->id,
                'user_id' => $admin->id,
                'title' => "Crombo'O Choco Hazelnut Resmi Hadir di Gerai Pilihan Roti'O",
                'slug' => 'crombo-o-choco-hazelnut-resmi-hadir-di-gerai-pilihan-rotio',
                'excerpt' => "Perpaduan puff pastry bundar renyah dengan isian cokelat hazelnut melimpah kini melengkapi jajaran menu favorit Roti'O.",
                'content' => "PT Sebastian Citra Indonesia terus menghadirkan inovasi produk untuk memanjakan pecinta bakery di Indonesia. Melalui peluncuran Crombo'O Choco Hazelnut, pelanggan kini dapat menikmati tekstur croissant berlapis yang renyah di luar namun lembut dan lumer di bagian dalam.\n\nCrombo'O dipanggang segar setiap hari dengan standar kualitas tinggi dan sangat cocok dipadukan bersama seri minuman Kopi'O maupun Butterscotch Latte.",
                'thumbnail' => "assets/images/CROMBO'O.png",
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_id' => $categoryModels['inovasi-menu']->id,
                'user_id' => $editor->id,
                'title' => 'Iced Butterscotch Latte: Teman Baru Roti Hangat di Perjalanan',
                'slug' => 'iced-butterscotch-latte-teman-baru-roti-hangat-di-perjalanan',
                'excerpt' => 'Keseimbangan espresso pilihan dan saus butterscotch creamy siap menyegarkan aktivitas harian komuter.',
                'content' => "Melengkapi kenikmatan Roti'O Signature Coffee Bun yang selalu disajikan hangat, Roti'O menghadirkan Iced Butterscotch Latte dalam jajaran minuman Kopi'O Series.\n\nRacikan kopi lembut dengan aroma karamel dan mentega manis ini dirancang praktis dalam kemasan siap bawa sehingga mudah dinikmati saat bepergian melalui stasiun maupun bandara.",
                'thumbnail' => 'assets/images/BUTTERSCOTCH LATTE.png',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $categoryModels['inovasi-menu']->id,
                'user_id' => $editor->id,
                'title' => 'Chocolate Brown Sugar Favorit Keluarga dan Non-Coffee Lovers',
                'slug' => 'chocolate-brown-sugar-favorit-keluarga-dan-non-coffee-lovers',
                'excerpt' => 'Varian cokelat pekat berpadu gula aren Nusantara menjadi pilihan minuman non-kopi paling diminati.',
                'content' => "Tidak hanya menghadirkan olahan kopi, Roti'O juga memastikan seluruh anggota keluarga dapat menikmati sajian minuman berkualitas melalui menu Chocolate Brown Sugar.\n\nKombinasi kakao premium dan manis legit gula aren menghadirkan rasa creamy yang seimbang ketika disantap bersama roti maupun pastry hangat.",
                'thumbnail' => 'assets/images/CHCOCOLATE BROWN SUGAR.png',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(9),
            ],
            [
                'category_id' => $categoryModels['promo-event']->id,
                'user_id' => $admin->id,
                'title' => "Perjalanan 11+ Tahun Roti'O: Menghangatkan Lebih dari 110 Kota",
                'slug' => 'perjalanan-11-tahun-rotio-menghangatkan-lebih-dari-110-kota',
                'excerpt' => 'Dimulai dari satu gerai di Stasiun Jakarta Kota pada 2012, kini Roti\'O telah melayani pelanggan di ratusan titik transit Nusantara.',
                'content' => "Sejak berdiri pada 23 Mei 2012, PT Sebastian Citra Indonesia berkomitmen menjaga konsistensi cita rasa dan kehangatan produk Roti'O.\n\nLebih dari satu dekade perjalanan tersebut dirayakan bersama ribuan karyawan dan jutaan pelanggan setia di stasiun, bandara, mal, serta rumah sakit di seluruh Indonesia.",
                'thumbnail' => 'assets/images/logo.png',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(14),
            ],
            [
                'category_id' => $categoryModels['ekspansi-gerai']->id,
                'user_id' => $admin->id,
                'title' => 'Ekspansi Gerai Baru di Koridor Transportasi Publik Jabodetabek',
                'slug' => 'ekspansi-gerai-baru-di-koridor-transportasi-publik-jabodetabek',
                'excerpt' => 'Penambahan outlet baru mempermudah komuter KRL dan pengguna kereta jarak jauh menikmati roti fresh from the oven.',
                'content' => "Guna memenuhi tingginya permintaan masyarakat dengan mobilitas tinggi, Roti'O terus memperluas jangkauan gerainya di area transit stasiun KRL, kereta cepat, dan terminal bandara.\n\nSetiap gerai baru dilengkapi oven berstandar tinggi sehingga aroma kopi khas Roti'O dapat langsung menyambut pelanggan sejak pagi hari.",
                'thumbnail' => null,
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(19),
            ],
            [
                'category_id' => $categoryModels['karier-komunitas']->id,
                'user_id' => $editor->id,
                'title' => "Program Sosial Roti'O Berbagi Untuk Anak Bangsa",
                'slug' => 'program-sosial-rotio-berbagi-untuk-anak-bangsa',
                'excerpt' => 'Wujud nyata kepedulian PT Sebastian Citra Indonesia dalam berbagi kebahagiaan dan paket roti hangat bagi komunitas.',
                'content' => "Sejalan dengan visi perusahaan untuk berbagi kenangan manis di setiap gigitan, Roti'O secara rutin menyelenggarakan program sosial bersama panti asuhan, sekolah, dan komunitas pekerja lapangan.\n\nMelalui kegiatan ini, tim gerai dan manajemen turun langsung membagikan paket roti hangat serta minuman segar.",
                'thumbnail' => null,
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(25),
            ],
            [
                'category_id' => $categoryModels['promo-event']->id,
                'user_id' => $admin->id,
                'title' => 'Paket Oleh-Oleh Box Isi 6 Lebih Hemat untuk Momen Keluarga',
                'slug' => 'paket-oleh-oleh-box-isi-6-lebih-hemat-untuk-momen-keluarga',
                'excerpt' => 'Bawa pulang 6 Coffee Bun hangat dengan kemasan eksklusif untuk rapat kantor atau buah tangan keluarga.',
                'content' => "Untuk memudahkan pelanggan yang ingin berbagi kehangatan bersama orang terdekat, Roti'O menghadirkan paket Box Oleh-Oleh Isi 6 dengan harga spesial.\n\nTersedia di seluruh gerai Roti'O dengan opsi pemesanan jumlah besar (Big Order) untuk acara seminar maupun perusahaan.",
                'thumbnail' => null,
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(31),
            ],
            [
                'category_id' => $categoryModels['promo-event']->id,
                'user_id' => $editor->id,
                'title' => 'Draft: Rencana Kampanye Menu Musiman Akhir Tahun',
                'slug' => 'draft-rencana-kampanye-menu-musiman-akhir-tahun',
                'excerpt' => 'Artikel draf internal untuk persiapan peluncuran promo bundel liburan akhir tahun.',
                'content' => 'Dokumen draf ini disiapkan oleh tim editorial untuk keperluan peninjauan sebelum dipublikasikan secara resmi ke halaman berita website.',
                'thumbnail' => null,
                'status' => News::STATUS_DRAFT,
                'published_at' => null,
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $galleryItems = [
            [
                'title' => "Roti'O Ice Cream Series — TV Landscape",
                'description' => "Tayangan promosi layar lebar seri Ice Cream Roti'O Indonesia yang lembut dan menyegarkan.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_1RO_ICE_CREAM.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O + Thai Tea Sea Salt — TV Landscape",
                'description' => 'Paduan hangat Coffee Bun dengan kesegaran Thai Tea Sea Salt.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_1RO+1THAITEA_SEASALT.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 1 Roti'O — TV Landscape",
                'description' => 'Sajian paket hangat untuk berbagi bersama keluarga dan rekan.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+1RO+GB.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 1 Thai Tea — TV Landscape",
                'description' => 'Kombinasi favorit roti kopi hangat dan minuman Thai Tea.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+1THAITEA.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 4 Minuman — TV Landscape",
                'description' => 'Paket lengkap sajian hangat dan minuman segar untuk acara spesial.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+4MINUM+GB.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O Kopdar — TV Landscape",
                'description' => "Momen kebersamaan dan kehangatan komunitas bersama Roti'O.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_KOPDAR.mp4',
                'is_featured' => true,
            ],
            [
                'title' => 'Merchandise Tumbler & Stiker — TV Landscape',
                'description' => "Koleksi merchandise eksklusif Tumbler dan stiker edisi spesial Roti'O.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_TUMBLER_KOA_BTA_STICKER_BDR.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O Ice Cream Series — TV Landscape",
                'description' => "Tayangan promosi layar lebar seri Ice Cream Roti'O Indonesia yang lembut dan menyegarkan.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_1RO_ICE_CREAM.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O + Thai Tea Sea Salt — TV Landscape",
                'description' => 'Paduan hangat Coffee Bun dengan kesegaran Thai Tea Sea Salt.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_1RO+1THAITEA_SEASALT.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 1 Roti'O — TV Landscape",
                'description' => 'Sajian paket hangat untuk berbagi bersama keluarga dan rekan.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+1RO+GB.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 1 Thai Tea — TV Landscape",
                'description' => 'Kombinasi favorit roti kopi hangat dan minuman Thai Tea.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+1THAITEA.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Paket 4 Roti'O + 4 Minuman — TV Landscape",
                'description' => 'Paket lengkap sajian hangat dan minuman segar untuk acara spesial.',
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_4RO+4MINUM+GB.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O Kopdar — TV Landscape",
                'description' => "Momen kebersamaan dan kehangatan komunitas bersama Roti'O.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_KOPDAR.mp4',
                'is_featured' => true,
            ],
            [
                'title' => 'Merchandise Tumbler & Stiker — TV Landscape',
                'description' => "Koleksi merchandise eksklusif Tumbler dan stiker edisi spesial Roti'O.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/TV_LANDSCAPE_TUMBLER_KOA_BTA_STICKER_BDR.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Video Anniversary 11 Tahun Roti'O Indonesia",
                'description' => "Dokumentasi perjalanan hangat Roti'O bersama pelanggan setia di seluruh Indonesia.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/VIDEO_ANNIVERSARY_ROTIO_11_TAHUN_MENTAH_(1)_(1)_(1)6.mp4',
                'is_featured' => true,
            ],
            [
                'title' => "Roti'O Signature Coffee Bun",
                'description' => 'Roti ikonik hangat beraroma kopi khas dengan isian mentega gurih meleleh.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/ROTIO ORIGINAL.png',
                'is_featured' => true,
            ],
            [
                'title' => "Crombo'O Choco Hazelnut",
                'description' => 'Kreasi pastry bundar berlapis renyah dengan balutan cokelat dan taburan kacang.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => "assets/images/CROMBO'O.png",
                'is_featured' => true,
            ],
            [
                'title' => 'Iced Butterscotch Latte',
                'description' => 'Paduan espresso segar dan saus butterscotch creamy dari seri minuman Kopi\'O.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/BUTTERSCOTCH LATTE.png',
                'is_featured' => true,
            ],
            [
                'title' => 'Chocolate Brown Sugar',
                'description' => 'Minuman cokelat pekat dengan gula aren Nusantara yang lembut menyegarkan.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/CHCOCOLATE BROWN SUGAR.png',
                'is_featured' => true,
            ],
            [
                'title' => "Logo Resmi Roti'O Indonesia",
                'description' => 'Identitas visual ikonik PT Sebastian Citra Indonesia berwarna kuning hangat.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/logo.png',
                'is_featured' => false,
            ],
            [
                'title' => 'Martabak Croissant',
                'description' => 'Croissant renyah dengan perpaduan isian cokelat dan keju gurih manis.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/MARTABAK CROISSANT.png',
                'is_featured' => false,
            ],
            [
                'title' => 'Chocolate Pastry',
                'description' => 'Pastry berlapis renyah dengan isian cokelat manis lembut.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/CHOCOLATE PASTRY.png',
                'is_featured' => false,
            ],
            [
                'title' => 'Ice Lychee Tea',
                'description' => 'Teh dingin segar berpadu manis alami buah leci.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/ICE LYCHEE TEA.png',
                'is_featured' => false,
            ],
            [
                'title' => "Roti'O Ice Cream Mix Vanilla Chocolate",
                'description' => 'Es krim dua rasa favorit, perpaduan vanila creamy dan cokelat klasik.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/ROTIO ICE CREAM MIX VANILLA CHOCOLATE.png',
                'is_featured' => false,
            ],
            [
                'title' => 'Rainbow Boba Sundae',
                'description' => 'Es krim lembut dengan topping boba kenyal warna-warni.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/RAINBOW BOBA SUNDAE.png',
                'is_featured' => false,
            ],
            [
                'title' => 'Ice Cream Cone',
                'description' => 'Es krim vanila-cokelat lembut dalam balutan cone renyah.',
                'type' => Gallery::TYPE_PHOTO,
                'file_path' => 'assets/images/ICE CREAM CONE.png',
                'is_featured' => false,
            ],
        ];

        foreach ($galleryItems as $gallery) {
            Gallery::updateOrCreate(['file_path' => $gallery['file_path']], $gallery);
        }

        $defaultMenus = [
            [
                'name' => "Roti'O Signature Coffee Bun",
                'category' => Menu::CATEGORY_SIGNATURE,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_SIGNATURE],
                'price' => 14000,
                'badge' => 'Best Seller',
                'is_hot' => true,
                'image' => 'assets/images/ROTIO ORIGINAL.png',
                'art_type' => 'bun',
                'description' => 'Roti ikonik berbentuk bulat dengan topping krim kopi renyah dan isian mentega gurih hangat yang meleleh.',
                'aroma' => 'Kopi panggang kuat & mentega manis',
                'texture' => 'Renyah di luar, lembut berongga di dalam',
                'pairing' => "Kopi'O Regal / Americano Panas",
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => "Crombo'O Choco Hazelnut",
                'category' => Menu::CATEGORY_PASTRY,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_PASTRY],
                'price' => 25000,
                'badge' => 'Favorit Baru',
                'is_hot' => true,
                'image' => "assets/images/CROMBO'O.png",
                'art_type' => 'crombo',
                'description' => 'Lapisan croissant bulat renyah dengan isian krim cokelat hazelnut melimpah dan taburan kacang panggang.',
                'aroma' => 'Mentega Perancis & cokelat panggang',
                'texture' => 'Flaky berlapis renyah, lumer di tengah',
                'pairing' => 'Butterscotch Latte',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Chocolate Pastry',
                'category' => Menu::CATEGORY_PASTRY,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_PASTRY],
                'price' => 19000,
                'badge' => 'Favorit Cokelat',
                'is_hot' => false,
                'image' => 'assets/images/CHOCOLATE PASTRY.png',
                'art_type' => 'pastry',
                'description' => 'Pastry berlapis renyah panggang keemasan dengan isian cokelat manis lembut di dalamnya.',
                'aroma' => 'Mentega panggang & cokelat manis',
                'texture' => 'Renyah berlapis & lembut di tengah',
                'pairing' => 'Iced Butterscotch Latte',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Golden Butter Croissant',
                'category' => Menu::CATEGORY_PASTRY,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_PASTRY],
                'price' => 18000,
                'badge' => 'Selalu Hangat',
                'is_hot' => false,
                'image' => null,
                'art_type' => 'croissant',
                'description' => 'Croissant klasik panggang keemasan dengan lipatan pastry tipis yang ringan dan harum mentega.',
                'aroma' => 'Butter panggang klasik',
                'texture' => 'Garing bersisik & empuk',
                'pairing' => 'Ice Cappuccino',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Savory Beef Pastry',
                'category' => Menu::CATEGORY_PASTRY,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_PASTRY],
                'price' => 19000,
                'badge' => 'Gurih',
                'is_hot' => false,
                'image' => null,
                'art_type' => 'pastry',
                'description' => 'Puff pastry hangat berisi daging sapi asap berbumbu gurih — pilihan pas untuk pengganjal perut cepat.',
                'aroma' => 'Rempah gurih & pastry panggang',
                'texture' => 'Renyah berlapis dengan isian juicy',
                'pairing' => 'Ice Lychee Tea',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Martabak Croissant',
                'category' => Menu::CATEGORY_PASTRY,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_PASTRY],
                'price' => 24000,
                'badge' => 'Kreasi Lokal',
                'is_hot' => true,
                'image' => 'assets/images/MARTABAK CROISSANT.png',
                'art_type' => 'croissant',
                'description' => 'Perpaduan unik croissant renyah dengan isian cokelat, keju parut, dan kacang karamel khas martabak Indonesia.',
                'aroma' => 'Keju gurih & cokelat manis',
                'texture' => 'Renyah manis-gurih seimbang',
                'pairing' => "Kopi'O Americano",
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => "Kopi'O Regal Signature",
                'category' => Menu::CATEGORY_BEVERAGE,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_BEVERAGE],
                'price' => 24000,
                'badge' => 'Terlaris',
                'is_hot' => true,
                'image' => null,
                'art_type' => 'coffee',
                'description' => "Es kopi susu creamy khas Roti'O dipadu sirup karamel lembut dan remahan biskuit Regal renyah.",
                'aroma' => 'Espresso segar & karamel susu',
                'texture' => 'Creamy sejuk dengan topping renyah',
                'pairing' => "Roti'O Signature Coffee Bun",
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Iced Butterscotch Latte',
                'category' => Menu::CATEGORY_BEVERAGE,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_BEVERAGE],
                'price' => 24000,
                'badge' => 'Creamy',
                'is_hot' => false,
                'image' => 'assets/images/BUTTERSCOTCH LATTE.png',
                'art_type' => 'coffee',
                'description' => 'Paduan espresso arabika-robusta pilihan, susu segar, dan manis legit saus butterscotch.',
                'aroma' => 'Kopi karamel & mentega manis',
                'texture' => 'Halus menyegarkan',
                'pairing' => 'Golden Butter Croissant',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Ice Lychee Tea',
                'category' => Menu::CATEGORY_BEVERAGE,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_BEVERAGE],
                'price' => 20000,
                'badge' => 'Segar',
                'is_hot' => false,
                'image' => 'assets/images/ICE LYCHEE TEA.png',
                'art_type' => 'tea',
                'description' => 'Seduhan teh melati dingin dengan kesegaran buah leci manis untuk melepas dahaga di perjalanan.',
                'aroma' => 'Teh floral & leci tropis',
                'texture' => 'Ringan & menyegarkan',
                'pairing' => 'Savory Beef Pastry',
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Chocolate Brown Sugar',
                'category' => Menu::CATEGORY_BEVERAGE,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_BEVERAGE],
                'price' => 23000,
                'badge' => 'Non-Coffee',
                'is_hot' => false,
                'image' => 'assets/images/CHCOCOLATE BROWN SUGAR.png',
                'art_type' => 'coffee',
                'description' => 'Cokelat pekat premium dengan swirl gula aren Nusantara dan susu creamy — favorit segala usia.',
                'aroma' => 'Kakao pekat & gula aren',
                'texture' => 'Kental lembut',
                'pairing' => "Roti'O Signature Coffee Bun",
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'name' => "Roti'O Ice Cream Mix Vanilla Chocolate",
                'category' => Menu::CATEGORY_DESSERT,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_DESSERT],
                'price' => 15000,
                'badge' => 'Favorit',
                'is_hot' => true,
                'image' => 'assets/images/ROTIO ICE CREAM MIX VANILLA CHOCOLATE.png',
                'art_type' => 'icecream',
                'description' => 'Perpaduan es krim lembut dua rasa favorit, vanila creamy dan cokelat klasik yang menyegarkan.',
                'aroma' => 'Vanila & cokelat susu',
                'texture' => 'Lembut lumer di mulut',
                'pairing' => "Crombo'O Choco Hazelnut",
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'Rainbow Boba Sundae',
                'category' => Menu::CATEGORY_DESSERT,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_DESSERT],
                'price' => 18000,
                'badge' => 'Manis Dingin',
                'is_hot' => true,
                'image' => 'assets/images/RAINBOW BOBA SUNDAE.png',
                'art_type' => 'icecream',
                'description' => 'Soft ice cream vanilla-cokelat lembut dengan taburan boba kenyal warna-warni yang menyegarkan.',
                'aroma' => 'Vanila susu & cokelat',
                'texture' => 'Lembut dingin & kenyal',
                'pairing' => 'Golden Butter Croissant',
                'is_active' => true,
                'sort_order' => 12,
            ],
            [
                'name' => 'Ice Cream Cone',
                'category' => Menu::CATEGORY_DESSERT,
                'category_label' => Menu::CATEGORIES[Menu::CATEGORY_DESSERT],
                'price' => 10000,
                'badge' => 'Renyah',
                'is_hot' => false,
                'image' => 'assets/images/ICE CREAM CONE.png',
                'art_type' => 'icecream',
                'description' => 'Es krim lembut vanila-cokelat dalam balutan cone renyah yang praktis dinikmati kapan saja.',
                'aroma' => 'Vanila manis & wafer panggang',
                'texture' => 'Creamy dingin & cone renyah',
                'pairing' => "Roti'O Signature Coffee Bun",
                'is_active' => true,
                'sort_order' => 13,
            ],
        ];

        foreach ($defaultMenus as $menuData) {
            Menu::updateOrCreate(['name' => $menuData['name']], $menuData);
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567890',
                'subject' => 'Permintaan Big Order Rapat Tahunan (100 Box)',
                'message' => 'Halo tim Roti\'O, kami dari PT Nusantara Sejahtera berencana memesan 100 pcs Coffee Bun dan 50 Kopi\'O untuk acara rapat di Jakarta Pusat hari Jumat pukul 08.30 WIB. Mohon informasi penawarannya.',
                'is_read' => false,
            ]);

            ContactMessage::create([
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@example.com',
                'phone' => '085678901234',
                'subject' => 'Pertanyaan Kerja Sama Lokasi Area Komersial',
                'message' => 'Selamat pagi, kami mengelola area komersial dekat stasiun transit di Bekasi dan tertarik mengajukan kerja sama pembukaan gerai Roti\'O.',
                'is_read' => false,
            ]);

            ContactMessage::create([
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@example.com',
                'phone' => '081987654321',
                'subject' => 'Apresiasi Pelayanan Gerai Stasiun Gambir',
                'message' => 'Terima kasih kepada staf Roti\'O Stasiun Gambir yang sangat ramah dan cepat melayani saat jam keberangkatan kereta pagi.',
                'is_read' => true,
                'read_at' => now()->subDay(),
            ]);
        }
    }
}
