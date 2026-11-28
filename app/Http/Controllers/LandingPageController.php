<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LandingPageController extends Controller
{
    /**
     * Display the CV. Daffin Mandiri Trans executive travel landing page.
     */
    public function index(): View
    {
        return view('landing', [
            'company' => $this->companyInfo(),
            'routes' => $this->routeCorridors(),
            'popularRoutes' => $this->popularRouteCards(),
            'fleet' => $this->fleetUnits(),
            'destinations' => $this->featuredDestinations(),
            'offices' => $this->branchOffices(),
            'values' => $this->serviceValues(),
            'floatingWhatsapp' => [
                'display' => '+62 822-8540-9249',
                'number' => '6282285409249',
                'message' => 'Halo Admin CV. Daffin Mandiri Trans (Travel Executive), saya ingin menanyakan informasi jadwal dan rute perjalanan.',
            ],
        ]);
    }

    /**
     * Get the core company profile and legal registration details.
     *
     * @return array{
     *     name: string,
     *     short_name: string,
     *     category: string,
     *     legality: string,
     *     motto: string,
     *     tagline_items: list<string>,
     * }
     */
    private function companyInfo(): array
    {
        return [
            'name' => 'CV. Daffin Mandiri Trans',
            'short_name' => 'DMT',
            'category' => 'Travel Executive',
            'legality' => 'AHU-0075570-AH.01.14 TAHUN 2026',
            'motto' => 'Perjalanan Anda Prioritas Kami',
            'tagline_items' => ['Aman', 'Nyaman', 'Tepat Waktu'],
        ];
    }

    /**
     * Get the two primary travel corridors across Sumatra as listed on the official banner.
     *
     * @return list<array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     badge: string,
     *     summary_start: string,
     *     summary_end: string,
     *     provinces: list<string>,
     *     stops: list<string>,
     * }>
     */
    private function routeCorridors(): array
    {
        return [
            [
                'id' => 'lintas-sumatra',
                'name' => 'Lintas Sumatra',
                'subtitle' => 'Jalur Utara: Riau — Sumatera Utara — Aceh',
                'badge' => 'Jalur Utara',
                'summary_start' => 'Pekanbaru',
                'summary_end' => 'Aceh',
                'provinces' => ['Riau', 'Sumatera Utara', 'Aceh'],
                'stops' => [
                    'Pekanbaru',
                    'Duri',
                    'Ujung Tanjung',
                    'Bagan Batu',
                    'Kota Pinang',
                    'Aek Nabara',
                    'Ranto Prapat',
                    'Aek Kanopan',
                    'Kisaran',
                    'Tebing Tinggi',
                    'Stabat',
                    'Medan',
                    'Aceh',
                ],
            ],
            [
                'id' => 'lintas-timur',
                'name' => 'Lintas Timur',
                'subtitle' => 'Jalur Selatan: Riau — Jambi — Sumatera Selatan — Lampung',
                'badge' => 'Jalur Selatan',
                'summary_start' => 'Pekanbaru',
                'summary_end' => 'Lampung',
                'provinces' => ['Riau', 'Jambi', 'Sumatera Selatan', 'Lampung'],
                'stops' => [
                    'Pekanbaru',
                    'Kerinci',
                    'Sorek',
                    'Rengat',
                    'Belilas',
                    'Kritang',
                    'Selensen',
                    'Jambi',
                    'Sungai Lilin',
                    'Palembang',
                    'Lampung',
                ],
            ],
        ];
    }

    /**
     * Get highlight route cards derived from the two main Sumatra corridors for quick visual clarity.
     *
     * @return list<array{
     *     from: string,
     *     to: string,
     *     corridor: string,
     *     corridor_id: string,
     *     via: string,
     *     highlight: string,
     * }>
     */
    private function popularRouteCards(): array
    {
        return [
            [
                'from' => 'Pekanbaru',
                'to' => 'Medan',
                'corridor' => 'Lintas Sumatra',
                'corridor_id' => 'lintas-sumatra',
                'via' => 'Duri • U. Tanjung • B. Batu • Ranto Prapat • Kisaran • T. Tinggi',
                'highlight' => 'Rute Favorit Riau – Sumut',
            ],
            [
                'from' => 'Medan',
                'to' => 'Banda Aceh',
                'corridor' => 'Lintas Sumatra',
                'corridor_id' => 'lintas-sumatra',
                'via' => 'Akses Lanjutan Lintas Utara Menuju Aceh',
                'highlight' => 'Koneksi Sumut – Aceh',
            ],
            [
                'from' => 'Pekanbaru',
                'to' => 'Kisaran',
                'corridor' => 'Lintas Sumatra',
                'corridor_id' => 'lintas-sumatra',
                'via' => 'Duri • Kota Pinang • Aek Nabara • Ranto Prapat • Aek Kanopan',
                'highlight' => 'Didukung Kantor Cabang Kisaran',
            ],
            [
                'from' => 'Pekanbaru',
                'to' => 'Jambi',
                'corridor' => 'Lintas Timur',
                'corridor_id' => 'lintas-timur',
                'via' => 'Kerinci • Sorek • Rengat • Belilas • Kritang • Selensen',
                'highlight' => 'Rute Favorit Riau – Jambi',
            ],
            [
                'from' => 'Pekanbaru',
                'to' => 'Palembang',
                'corridor' => 'Lintas Timur',
                'corridor_id' => 'lintas-timur',
                'via' => 'Kerinci • Rengat • Jambi • Sungai Lilin',
                'highlight' => 'Didukung Kantor Cabang Palembang',
            ],
            [
                'from' => 'Palembang',
                'to' => 'Lampung',
                'corridor' => 'Lintas Timur',
                'corridor_id' => 'lintas-timur',
                'via' => 'Terusan Jalur Lintas Timur Sumatra Bagian Selatan',
                'highlight' => 'Koneksi Sumsel – Lampung',
            ],
        ];
    }

    /**
     * Get the four executive fleet units displayed on the banner.
     *
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     category: string,
     *     image: string,
     *     capacity: string,
     *     highlights: list<string>,
     *     description: string,
     * }>
     */
    private function fleetUnits(): array
    {
        return [
            [
                'slug' => 'hiace',
                'name' => 'Hiace',
                'category' => 'Executive Commuter Van',
                'image' => 'images/fleet-hiace.jpg',
                'capacity' => '10–14 Penumpang',
                'highlights' => ['Kabin Luas & Tinggi', 'Full AC Merata', 'Bagasi Lega'],
                'description' => 'Armada komuter eksekutif dengan ruang kabin lega untuk kenyamanan perjalanan jarak jauh antar provinsi.',
            ],
            [
                'slug' => 'innova-reborn',
                'name' => 'Innova Reborn',
                'category' => 'Premium Executive MPV',
                'image' => 'images/fleet-innova.jpg',
                'capacity' => '6–7 Penumpang',
                'highlights' => ['Suspensi Empuk', 'Kursi Reclining', 'Kabin Senyap'],
                'description' => 'Pilihan utama kelas eksekutif dengan kenyamanan premium dan performa tangguh di jalur lintas Sumatra.',
            ],
            [
                'slug' => 'avanza',
                'name' => 'Avanza',
                'category' => 'Executive Family MPV',
                'image' => 'images/fleet-avanza.jpg',
                'capacity' => '6–7 Penumpang',
                'highlights' => ['AC Double Blower', 'Lincah & Andal', 'Nyaman Keluarga'],
                'description' => 'Armada serbaguna yang terawat bersih dan sigap menjangkau berbagai titik kota lintas provinsi.',
            ],
            [
                'slug' => 'sigra',
                'name' => 'Sigra',
                'category' => 'Compact Executive MPV',
                'image' => 'images/fleet-sigra.jpg',
                'capacity' => '5–6 Penumpang',
                'highlights' => ['Efisien & Gesit', 'Kabin Bersih', 'Ramah Perjalanan'],
                'description' => 'Solusi mobilitas eksekutif yang efisien, bersih, dan tepat waktu untuk kebutuhan perjalanan personal maupun bisnis.',
            ],
        ];
    }

    /**
     * Get the seven featured Sumatran cities showcased on the banner.
     *
     * @return list<array{
     *     city: string,
     *     province: string,
     *     landmark: string,
     *     corridor: string,
     *     accent: string,
     * }>
     */
    private function featuredDestinations(): array
    {
        return [
            [
                'city' => 'Medan',
                'province' => 'Sumatera Utara',
                'landmark' => 'Masjid Raya Al-Mashun',
                'corridor' => 'Lintas Sumatra',
                'accent' => 'from-blue-900 to-sky-700',
            ],
            [
                'city' => 'Banda Aceh',
                'province' => 'Aceh',
                'landmark' => 'Masjid Raya Baiturrahman',
                'corridor' => 'Lintas Sumatra',
                'accent' => 'from-indigo-900 to-blue-700',
            ],
            [
                'city' => 'Pangkalan Kerinci',
                'province' => 'Riau',
                'landmark' => 'Pusat Kota Pelalawan',
                'corridor' => 'Lintas Timur',
                'accent' => 'from-sky-800 to-cyan-700',
            ],
            [
                'city' => 'Pekanbaru',
                'province' => 'Riau',
                'landmark' => 'Masjid Agung An-Nur',
                'corridor' => 'Lintas Sumatra & Timur',
                'accent' => 'from-blue-800 to-indigo-700',
            ],
            [
                'city' => 'Palembang',
                'province' => 'Sumatera Selatan',
                'landmark' => 'Jembatan Ampera',
                'corridor' => 'Lintas Timur',
                'accent' => 'from-sky-900 to-blue-700',
            ],
            [
                'city' => 'Jambi',
                'province' => 'Jambi',
                'landmark' => 'Tugu Keris Siginjai',
                'corridor' => 'Lintas Timur',
                'accent' => 'from-blue-900 to-cyan-800',
            ],
            [
                'city' => 'Lampung',
                'province' => 'Lampung',
                'landmark' => 'Menara Siger',
                'corridor' => 'Lintas Timur',
                'accent' => 'from-indigo-950 to-blue-800',
            ],
        ];
    }

    /**
     * Get the five official branch offices and phone numbers from the banner.
     *
     * @return list<array{
     *     name: string,
     *     city: string,
     *     phone_display: string,
     *     phone_tel: string,
     *     whatsapp_number: string,
     *     coverage: string,
     * }>
     */
    private function branchOffices(): array
    {
        return [
            [
                'name' => 'Kantor Medan',
                'city' => 'Medan',
                'phone_display' => '0813-8810-084',
                'phone_tel' => '08138810084',
                'whatsapp_number' => '628138810084',
                'coverage' => 'Medan, Tebing Tinggi & Lintas Utara',
            ],
            [
                'name' => 'Kantor Pekanbaru',
                'city' => 'Pekanbaru',
                'phone_display' => '0813-8810-082',
                'phone_tel' => '08138810082',
                'whatsapp_number' => '628138810082',
                'coverage' => 'Hub Pekanbaru, Duri, Kerinci & Sorek',
            ],
            [
                'name' => 'Kantor Kisaran',
                'city' => 'Kisaran',
                'phone_display' => '0813-2111-892',
                'phone_tel' => '08132111892',
                'whatsapp_number' => '628132111892',
                'coverage' => 'Kisaran, Aek Kanopan & Rantau Prapat',
            ],
            [
                'name' => 'Kantor Palembang',
                'city' => 'Palembang',
                'phone_display' => '0822-8540-9249',
                'phone_tel' => '082285409249',
                'whatsapp_number' => '6282285409249',
                'coverage' => 'Palembang, Sungai Lilin, Jambi & Lampung',
            ],
            [
                'name' => 'Kantor Aceh',
                'city' => 'Banda Aceh',
                'phone_display' => '0895-3702-32284',
                'phone_tel' => '0895370232284',
                'whatsapp_number' => '62895370232284',
                'coverage' => 'Banda Aceh & Wilayah Aceh',
            ],
        ];
    }

    /**
     * Get the three core service pillars highlighted on the banner.
     *
     * @return list<array{
     *     title: string,
     *     description: string,
     * }>
     */
    private function serviceValues(): array
    {
        return [
            [
                'title' => 'Aman',
                'description' => 'Operasional resmi berbadan hukum dengan pengemudi berpengalaman serta pemeriksaan armada rutin sebelum keberangkatan.',
            ],
            [
                'title' => 'Nyaman',
                'description' => 'Unit eksekutif Hiace, Innova Reborn, Avanza, dan Sigra dengan kabin bersih, AC sejuk, dan kursi ergonomis.',
            ],
            [
                'title' => 'Tepat Waktu',
                'description' => 'Komitmen penjemputan terkoordinasi dan jadwal keberangkatan disiplin demi kelancaran agenda perjalanan Anda.',
            ],
        ];
    }
}
