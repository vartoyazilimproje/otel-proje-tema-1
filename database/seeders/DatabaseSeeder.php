<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@kogsuitotel.com'),
        ], [
            'name' => env('ADMIN_NAME', 'Koğ Suit Admin'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            'is_admin' => true,
        ]);

        $amenities = collect([
            ['name' => 'Ücretsiz Wi-Fi', 'icon' => 'wifi', 'description' => 'Tüm alanlarda kesintisiz yüksek hızlı internet.', 'is_highlighted' => true],
            ['name' => 'Otopark', 'icon' => 'local_parking', 'description' => 'Misafirlerimize özel güvenli otopark alanı.', 'is_highlighted' => true],
            ['name' => 'Kahvaltı', 'icon' => 'restaurant', 'description' => 'Yöresel lezzetlerle zenginleştirilmiş sabah kahvaltısı.', 'is_highlighted' => true],
            ['name' => '7/24 Resepsiyon', 'icon' => 'concierge', 'description' => 'İhtiyaçlarınız için her an hizmetinizdeyiz.', 'is_highlighted' => true],
            ['name' => 'Merkezi İklimlendirme', 'icon' => 'ac_unit', 'description' => 'Dört mevsim dengeli ve sessiz iklim konforu.'],
            ['name' => 'Espresso Makinesi', 'icon' => 'coffee_maker', 'description' => 'Odada özel kahve deneyimi.'],
            ['name' => '55" Smart TV', 'icon' => 'tv', 'description' => 'Akıllı TV ve dijital yayın erişimi.'],
            ['name' => 'Elektronik Kasa', 'icon' => 'lock', 'description' => 'Kişisel eşyalarınız için güvenli saklama alanı.'],
            ['name' => '24 Saat Oda Servisi', 'icon' => 'room_service', 'description' => 'Günün her saatinde oda servisi.'],
            ['name' => 'Geniş Gardırop', 'icon' => 'checkroom', 'description' => 'Uzun konaklamalar için ferah depolama alanı.'],
        ])->mapWithKeys(function (array $item, int $index) {
            $amenity = Amenity::updateOrCreate(
                ['name' => $item['name']],
                $item + ['sort_order' => $index + 1]
            );

            return [$item['name'] => $amenity];
        });

        $gallery = [
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDfoZiefLdJL6hRFPArSrnPaptqWASrhhb0Bbjj97_O2JDzrSM9lf-GjVrILDLEWO4oGlCh3cCURC_l-PpLxsY1UGCLO6ZryM2QgW5Sjb5iDUuEw-MJWGDAACAmlCVFjPjET0jGno8RIhcl5b4OtE5R9azkgBoWZMnJfiyXUp04alxtds7Jo1v_1W6eMCIrBliYrCBF3scaLTEsadpf21xp3DuR-mOT-mSqeULa35hCM_i1d0DMfhMDazkVmR5Bx6x2jmFYLU9FPMY',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuC3Ma0g0AtT_8zgfkFzernX1G1KwmojGs3zmhpZQnVG_807MkAxL8rEpFsSuqHwCdd_oLwfwkMUsmviRFK5GueBU5aTBqmwYcjBxX2ZaWAdeUq7il-EufG-cIC4IhppBmFfhha9UJMvDgUD4rUoKBnkKf3ox4A3AwLQTOjPb4GIDK2HM3aYbfRVj_JT4fULaR7wLA8DIacV4gQguNxu2ftX_zujXq6SveQbwkalC1M8Al2H_cpfZtB0yjIf669JuRNa6myNZYt-r80',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuBdoAmra5DmHY93U5Pr-MuWChXLjXafBn-9mIIE0CjwIc9LgGlDTDuKp1_JiL2wsSToLSoIVAvNPCXJ1za0-p441e5Ds03l51lePQMr8vKDPn-R07YgJHxmtbjk2pHAJ4zh4Es5iy4bY6Kn04_hLBV7dZdt13xWOxhT042lPtRswr-V34f70EQWVnOWP7Xh1O_dWaHevCIlHDCqehfCgfj_jNGmg8EPbzgfWL7-UYjt6lPYl6eYFRXkNMjmVvjV9BVx2qfxVmItvD4',
        ];

        $rooms = [
            [
                'slug' => 'zirve-suit',
                'name' => 'Zirve Süit',
                'subtitle' => 'Premium Dağ Manzaralı Suit',
                'description' => 'Varto dağlarının panoramik manzarası, özel teras ve her detayda tavizsiz lüks sunan en özel odamız.',
                'long_description' => 'Varto’nun eşsiz dağ manzarasına karşı konumlandırılmış Zirve Süit, doğanın ham güzelliğini modern ve minimalist bir konforla buluşturur. Geniş pencerelerden içeri dolan doğal ışık, odanın toprak tonlarındaki renk paletini ve özenle seçilmiş doğal taş detaylarını öne çıkarır. Geniş oturma alanı, özel çalışma masası ve derin küvetli banyosuyla hem iş hem tatil amaçlı konaklamalar için rafine bir sığınak sunar.',
                'price_per_night' => 4500,
                'tax_fee' => 350,
                'size_sqm' => 65,
                'bed_type' => '1 Çift Kişilik Büyük Yatak',
                'view_type' => 'Dağ',
                'capacity_adults' => 2,
                'capacity_children' => 1,
                'hero_image_url' => $gallery[0],
                'card_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD87y7Jz9dYySCz87GeVz6ZlYVW3PFPH6mrYJxoC130gDl3l5td7SDBlJD3UJGo8CPrhYWVMaSbilhlYRGWOHTQVT32yCcrRFQ1b6YUZ_wyrXmGRRCsFlBl4H-5eU0_uoImKhzSen6VXhURmrRMJD_MpX4ST0TzmOAx3_qUDeY98gwD0sxeYYTGDoTWaCX8hdX-xvFR2WXHO7DxSgD-Ul--eAE7s9Ov7dB4rVgCtp3sJ_eC-HwtAcpNy1lImZiZvuUoPnwA4LjwUU0',
                'gallery_images' => $gallery,
                'is_featured' => true,
                'sort_order' => 1,
                'numbers' => [['101', '1. Kat'], ['102', '1. Kat'], ['105', '2. Kat'], ['304', '3. Kat']],
            ],
            [
                'slug' => 'vadi-manzarali-oda',
                'name' => 'Vadi Manzaralı Oda',
                'subtitle' => 'Sakin Vadi Görünümü',
                'description' => 'Yemyeşil vadi manzarası sunan, alanı ve ışığı vurgulayan minimalist bir dekora sahip huzurlu bir sığınak.',
                'long_description' => 'Vadi Manzaralı Oda, Koğ Suit Otel’in sakin ve yalın konaklama yaklaşımını geniş pencere açıklıkları, açık renk yüzeyler ve sıcak ahşap detaylarla bir araya getirir. Gün ışığını merkeze alan planı sayesinde kısa ve orta süreli konaklamalar için dingin bir atmosfer oluşturur.',
                'price_per_night' => 2800,
                'tax_fee' => 250,
                'size_sqm' => 42,
                'bed_type' => '1 Çift Kişilik',
                'view_type' => 'Vadi',
                'capacity_adults' => 2,
                'capacity_children' => 0,
                'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDiqC9NmKSl0ddjcEsxkrQy5_T-qxHEKqdG6DDyGX9htEVC3W0yIUPbeB8fTO6VKEAmH4bauZ2rXNzCPqtW-tYWoUZpQLSwOJyO2FJpXyWMWDbfWvm1Z6-1vR4-12-YpQxjOENKt9eGaj2xA9aqCAy09SuFMgF61qGGoc8tcH8JczYuY4vU13eOvMuQHONo8bSnoiIaIjRAxfNUYXm6NaYMHdMVD28ZmABO6VMBUXVEpKfuno3rWeq-ITPR8q2ukwxEF9Fy7wbAIEY',
                'card_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDiqC9NmKSl0ddjcEsxkrQy5_T-qxHEKqdG6DDyGX9htEVC3W0yIUPbeB8fTO6VKEAmH4bauZ2rXNzCPqtW-tYWoUZpQLSwOJyO2FJpXyWMWDbfWvm1Z6-1vR4-12-YpQxjOENKt9eGaj2xA9aqCAy09SuFMgF61qGGoc8tcH8JczYuY4vU13eOvMuQHONo8bSnoiIaIjRAxfNUYXm6NaYMHdMVD28ZmABO6VMBUXVEpKfuno3rWeq-ITPR8q2ukwxEF9Fy7wbAIEY',
                'gallery_images' => $gallery,
                'is_featured' => true,
                'sort_order' => 2,
                'numbers' => [['201', '2. Kat'], ['202', '2. Kat']],
            ],
            [
                'slug' => 'standart-oda',
                'name' => 'Standart Oda',
                'subtitle' => 'Sessiz ve Zarif Başlangıç',
                'description' => 'Samimi ve zarif. Özenle tasarlanmış bir alanda tüm temel konforları sunan başlangıç noktası.',
                'long_description' => 'Standart Oda, rafine sadelik ve kullanışlı konforu dengeler. Minimal mobilya dili, temiz yüzeyler ve sessiz renk paletiyle Varto keşifleri sonrası huzurlu bir geri çekilme alanı sağlar.',
                'price_per_night' => 1800,
                'tax_fee' => 180,
                'size_sqm' => 30,
                'bed_type' => '1 Çift Kişilik',
                'view_type' => 'Avlu',
                'capacity_adults' => 2,
                'capacity_children' => 0,
                'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCb6MEEGcWLfjWtdtdkf-rsIIK40PvM3BhyAtmlke-jIGPe6Pee_WH9vYxF7VZ1-qYGSHTulAU_Iffw-XnLBnpCtCORV6HMpj6Mx9DE4VdEY8Zo_hijZq1BzijpL9nGjuGFhhCSmOlMYynJiNRvhXWuO8EioLhp5BjVYG_MR-kg1NA_fBr8_0XtApRSsS-oYHFjeunqQ7qA2Tluv5cvIUOW_6Q97rxxTfhIXCRUxM4DfHGk4zbr4jGPDIntiDuGt5gUecp_zmz3VUY',
                'card_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB_RxdpDJK9DA4YZhAAWgV6lllFvuertyPo72Bm3OV457s97sQ1ZuMh4g8i-pmwT6jzV90R3V8AbPijbtXdieXWWF2EvUGN_e48K6NGc-MkXRvt8k9FMSvlZ6oYUvkQyrSTvhjRnz9KkLBnJ11y7pw2oLXI3cwKG_l_xI0V_jaSLJEBXo-QwwL8JzxMOHccFeoZUJ2nfxtGdXl3JLsAe8mEPCHerinrN20WzAPR9620ffPS0L-UazH_mKBtzo8FjrYwlp864xlucLM',
                'gallery_images' => $gallery,
                'is_featured' => true,
                'sort_order' => 3,
                'numbers' => [['301', '3. Kat'], ['302', '3. Kat']],
            ],
            [
                'slug' => 'iki-yatakli-yonetici-odasi',
                'name' => 'İki Yataklı Yönetici Odası',
                'subtitle' => 'Paylaşımlı Konfor',
                'description' => 'Seyahat arkadaşları veya meslektaşlar için ideal; geniş alan, iki tek kişilik yatak ve çalışma alanı.',
                'long_description' => 'İki Yataklı Yönetici Odası, iş seyahatleri ve beraber konaklayan misafirler için düzenlenmiş ferah bir plandır. Temiz çizgiler, doğal ışık ve iki ayrı yatak düzeniyle işlevsel ama sakin bir deneyim sağlar.',
                'price_per_night' => 3200,
                'tax_fee' => 280,
                'size_sqm' => 50,
                'bed_type' => '2 Tek Kişilik',
                'view_type' => 'Dağ',
                'capacity_adults' => 2,
                'capacity_children' => 1,
                'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCcWz9IsAqIv2bUXeEYICIVBBlnJA_fNCSkR1QWBx5jOwHsHoDvuUPqhIQwH-IiwSoMRYEYCklSfj39yYk2-2__6KgEbdsS3Ekjm55eoUG5Sls-wBeV_4BGazZNM3yh3VWSbwP1uig62ItfIVjITSFq657QNFPTYzyRjyToOvy1ToA1kQPLELfTkwXJAAVNPvzae-eRAgRomcunQdN8OHuNeW9vDflAfB9n6c7Rdvy7ID35lvsSrmT4YZ9PKP8qWPzL_aZ2QHxz0Uo',
                'card_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCcWz9IsAqIv2bUXeEYICIVBBlnJA_fNCSkR1QWBx5jOwHsHoDvuUPqhIQwH-IiwSoMRYEYCklSfj39yYk2-2__6KgEbdsS3Ekjm55eoUG5Sls-wBeV_4BGazZNM3yh3VWSbwP1uig62ItfIVjITSFq657QNFPTYzyRjyToOvy1ToA1kQPLELfTkwXJAAVNPvzae-eRAgRomcunQdN8OHuNeW9vDflAfB9n6c7Rdvy7ID35lvsSrmT4YZ9PKP8qWPzL_aZ2QHxz0Uo',
                'gallery_images' => $gallery,
                'is_featured' => false,
                'sort_order' => 4,
                'numbers' => [['401', '4. Kat'], ['402', '4. Kat']],
            ],
        ];

        foreach ($rooms as $roomData) {
            $numbers = $roomData['numbers'];
            unset($roomData['numbers']);

            $room = RoomType::updateOrCreate(['slug' => $roomData['slug']], $roomData);
            $room->amenities()->sync($amenities->pluck('id'));

            foreach ($numbers as [$number, $floor]) {
                $room->roomNumbers()->updateOrCreate(['number' => $number], [
                    'floor_label' => $floor,
                    'is_available' => true,
                ]);
            }
        }
    }
}
