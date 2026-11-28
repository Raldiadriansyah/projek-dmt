<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_all_poster_information_route_cards_and_floating_whatsapp(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Required navigation menu items
        $response->assertSeeInOrder(['Beranda', 'Rute', 'Tentang Kami', 'Kontak']);

        // No reservation or ticket booking form
        $response->assertDontSee('form-pemesanan');
        $response->assertDontSee('Pesan Tiket');

        // Floating WhatsApp button targeting +62 822-8540-9249
        $response->assertSee('floating-whatsapp-btn');
        $response->assertSee('https://wa.me/6282285409249', false);
        $response->assertSee('+62 822-8540-9249');

        // Company identity, legality, tagline, and motto
        $response->assertSee('CV. Daffin Mandiri Trans');
        $response->assertSee('Travel Executive');
        $response->assertSee('AHU-0075570-AH.01.14 TAHUN 2026');
        $response->assertSee('Perjalanan Anda Prioritas Kami');
        $response->assertSee('Aman');
        $response->assertSee('Nyaman');
        $response->assertSee('Tepat Waktu');

        // Four executive fleet units
        foreach (['Hiace', 'Innova Reborn', 'Avanza', 'Sigra'] as $vehicle) {
            $response->assertSee($vehicle);
        }

        // Route corridors, popular cards, and all stops from the poster
        $response->assertSee('Lintas Sumatra');
        $response->assertSee('Lintas Timur');
        $response->assertSee('Kartu Rute Perjalanan Antar Kota');
        foreach ([
            'Pekanbaru',
            'Duri',
            'U. Tanjung',
            'B. Batu',
            'Kota Pinang',
            'Aek Nabara',
            'Ranto Prapat',
            'Aek Kanopan',
            'Kisaran',
            'T. Tinggi',
            'Medan',
            'Aceh',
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
        ] as $city) {
            $response->assertSee($city);
        }

        // Seven featured destination cities
        foreach (['Banda Aceh', 'Pangkalan Kerinci'] as $featuredCity) {
            $response->assertSee($featuredCity);
        }

        // Five official branch offices and exact phone numbers
        $offices = [
            'Kantor Medan' => '0813-8810-084',
            'Kantor Pekanbaru' => '0813-8810-082',
            'Kantor Kisaran' => '0813-2111-892',
            'Kantor Palembang' => '0822-8540-9249',
            'Kantor Aceh' => '0895-3702-32284',
        ];

        foreach ($offices as $officeName => $phone) {
            $response->assertSee($officeName);
            $response->assertSee($phone);
        }
    }
}
