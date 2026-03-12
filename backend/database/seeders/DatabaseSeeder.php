<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Bersihkan tabel (urutan penting karena ada FK) ──────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('carts')->truncate();
        DB::table('books')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── Users ────────────────────────────────────────────────────────────
        $adminId = DB::table('users')->insertGetId([
            'name'       => 'Admin KamarBaca',
            'email'      => 'admin@kamarbaca.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'avatar'     => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name'       => 'Budi Santoso',
            'email'      => 'budi@example.com',
            'password'   => Hash::make('password'),
            'role'       => 'customer',
            'avatar'     => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // ── Kategori ─────────────────────────────────────────────────────────
        $sastraId   = DB::table('categories')->insertGetId([
            'name'        => 'Sastra Indonesia',
            'description' => 'Karya sastra terbaik dari penulis-penulis Indonesia.',
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        $fiksiId = DB::table('categories')->insertGetId([
            'name'        => 'Fiksi',
            'description' => 'Novel dan cerita fiksi dari berbagai genre.',
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        $nonfiksiId = DB::table('categories')->insertGetId([
            'name'        => 'Non-Fiksi',
            'description' => 'Buku biografi, esai, dan kisah nyata.',
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        $sejarahId = DB::table('categories')->insertGetId([
            'name'        => 'Sejarah & Budaya',
            'description' => 'Buku tentang sejarah Indonesia dan budaya Nusantara.',
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        $selfhelpId = DB::table('categories')->insertGetId([
            'name'        => 'Self-Help',
            'description' => 'Buku pengembangan diri, motivasi, dan produktivitas.',
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        // ── 5 Buku Sastra Indonesia ──────────────────────────────────────────
        $books = [
            [
                'category_id' => $sastraId,
                'title'       => 'Laskar Pelangi',
                'author'      => 'Andrea Hirata',
                'description' => 'Kisah luar biasa tentang persahabatan sekelompok anak di Belitung yang berjuang mengejar mimpi di tengah keterbatasan. Novel ini menggugah semangat dan membuktikan bahwa tekad kuat mampu mengalahkan segala rintangan. Salah satu novel terlaris dalam sejarah Indonesia.',
                'price'       => 95000,
                'stock'       => 50,
                'cover_image' => null,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
            [
                'category_id' => $sastraId,
                'title'       => 'Bumi Manusia',
                'author'      => 'Pramoedya Ananta Toer',
                'description' => 'Buku pertama dari Tetralogi Buru. Kisah Minke, seorang pribumi cerdas di era kolonial Belanda yang menemukan cinta, identitas, dan perlawanan. Sebuah mahakarya sastra yang menggugat ketidakadilan dan menghargai nilai kemanusiaan.',
                'price'       => 115000,
                'stock'       => 35,
                'cover_image' => null,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
            [
                'category_id' => $sastraId,
                'title'       => 'Ronggeng Dukuh Paruk',
                'author'      => 'Ahmad Tohari',
                'description' => 'Novel yang mengisahkan Srintil, seorang ronggeng berbakat dari Dukuh Paruk, dan Rasus, pemuda yang mencintainya. Berlatar belakang peristiwa 1965, novel ini menghadirkan potret kehidupan desa Jawa yang kaya budaya namun rentan dimanipulasi oleh kekuatan politik.',
                'price'       => 88000,
                'stock'       => 28,
                'cover_image' => null,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
            [
                'category_id' => $fiksiId,
                'title'       => 'Pulang',
                'author'      => 'Tere Liye',
                'description' => 'Kisah Bujang, seorang anak dari pedalaman Sumatera yang tumbuh menjadi petarung tangguh dalam dunia kegelapan. Sebuah perjalanan panjang menemukan makna pulang, keluarga, dan identitas diri. Novel penuh aksi dengan pesan moral yang kuat.',
                'price'       => 79000,
                'stock'       => 60,
                'cover_image' => null,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
            [
                'category_id' => $sastraId,
                'title'       => 'Negeri 5 Menara',
                'author'      => 'Ahmad Fuadi',
                'description' => 'Kisah enam santri dari berbagai penjuru Indonesia yang bertemu di Pondok Madani dan bersama-sama merajut mimpi untuk menaklukkan dunia. Diinspirasi dari kisah nyata, novel ini membuktikan kekuatan doa, kerja keras, dan persahabatan.',
                'price'       => 85000,
                'stock'       => 45,
                'cover_image' => null,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
        ];

        DB::table('books')->insert($books);

        $this->command->info('✅ Seeder berhasil dijalankan!');
        $this->command->info('');
        $this->command->info('👤 Admin   → admin@kamarbaca.com   / password');
        $this->command->info('👤 Customer → budi@example.com    / password');
        $this->command->info('');
        $this->command->info('📚 5 buku berhasil ditambahkan:');
        $this->command->info('   1. Laskar Pelangi — Andrea Hirata');
        $this->command->info('   2. Bumi Manusia — Pramoedya Ananta Toer');
        $this->command->info('   3. Ronggeng Dukuh Paruk — Ahmad Tohari');
        $this->command->info('   4. Pulang — Tere Liye');
        $this->command->info('   5. Negeri 5 Menara — Ahmad Fuadi');
    }
}