<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'WEB-01', 'name' => 'Laravel Dasar', 'status' => 'open'],
            ['code' => 'WEB-02', 'name' => 'Web Modern dengan Laravel 11', 'status' => 'open'],
            ['code' => 'WEB-03', 'name' => 'Pemrograman PHP Lanjutan', 'status' => 'open'],
            ['code' => 'WEB-04', 'name' => 'REST API dengan Laravel Sanctum', 'status' => 'open'],
            ['code' => 'WEB-05', 'name' => 'Eloquent ORM & Relasi Database', 'status' => 'open'],
            ['code' => 'WEB-06', 'name' => 'Blade Templating & Komponen UI', 'status' => 'open'],
            ['code' => 'WEB-07', 'name' => 'Autentikasi & Keamanan Aplikasi Web', 'status' => 'open'],
            ['code' => 'WEB-08', 'name' => 'Testing Aplikasi Laravel dengan Pest', 'status' => 'open'],
            ['code' => 'WEB-09', 'name' => 'Optimasi Query MySQL untuk Web', 'status' => 'open'],
            ['code' => 'WEB-10', 'name' => 'Deployment Laravel di Server Linux', 'status' => 'open'],
            ['code' => 'WEB-11', 'name' => 'Arsitektur MVC dan Clean Code PHP', 'status' => 'open'],
            ['code' => 'WEB-12', 'name' => 'Live Search & Pagination Interaktif', 'status' => 'open'],
            ['code' => 'DB-101', 'name' => 'Perancangan Basis Data Relasional', 'status' => 'open'],
            ['code' => 'DB-102', 'name' => 'Administrasi MySQL & phpMyAdmin', 'status' => 'closed'],
            ['code' => 'DB-103', 'name' => 'Indexing dan Transaksi Database', 'status' => 'closed'],
            ['code' => 'JS-101', 'name' => 'JavaScript Modern ES6+', 'status' => 'open'],
            ['code' => 'JS-102', 'name' => 'DOM Manipulation & Event Handling', 'status' => 'closed'],
            ['code' => 'JS-103', 'name' => 'Asynchronous Fetch & Ajax', 'status' => 'open'],
            ['code' => 'UI-101', 'name' => 'Bootstrap UI', 'status' => 'draft'],
            ['code' => 'UI-102', 'name' => 'Desain Responsif Mobile-First', 'status' => 'closed'],
            ['code' => 'AJAX-101', 'name' => 'jQuery dan Ajax', 'status' => 'draft'],
            ['code' => 'Q-MIN', 'name' => 'Uji kuota minimum', 'status' => 'draft'],
            ['code' => 'GIT-101', 'name' => 'Version Control dengan Git & GitHub', 'status' => 'open'],
            ['code' => 'SEC-101', 'name' => 'Validasi Input & Pencegahan SQL Injection', 'status' => 'closed'],
        ];

        foreach ($courses as $item) {
            Course::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
