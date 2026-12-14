<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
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
                'operational_hours' => '07.00 – 22.00 WIB',
                'instagram_url' => 'https://www.instagram.com/rotio.indonesia',
                'tiktok_url' => 'https://www.tiktok.com/@rotio.indonesia',
                'facebook_url' => 'https://www.facebook.com/rotio.indonesia',
                'youtube_url' => 'https://www.youtube.com/@rotioindonesia',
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
                'title' => "Video Anniversary 11 Tahun Roti'O Indonesia",
                'description' => "Dokumentasi perjalanan hangat Roti'O bersama pelanggan setia di seluruh Indonesia.",
                'type' => Gallery::TYPE_VIDEO,
                'file_path' => 'assets/videos/VIDEO_ANNIVERSARY_ROTIO_11_TAHUN_MENTAH_(1)_(1)_(1)6.mp4',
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
