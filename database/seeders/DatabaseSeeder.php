<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            "login" => "Admin",
            "email" => "admin@example.com",
            "full_name" => "Администартор системы",
            "phone" => "8(999)111-11-11",
            "password" => Hash::make("KorokNET"),
        ]);

        User::create([
            "login" => "Testuser",
            "email" => "testuser@example.com",
            "full_name" => "Тестовый пользователь",
            "phone" => "8(999)111-11-11",
            "password" => Hash::make("password"),
        ]);

        Course::create([
            "name" => "Программирование",
            "description" => "Программирвоание",
            "price" => 15000,
        ]);
        Course::create([
            "name" => "Базы данных",
            "description" => "Базы данных",
            "price" => 15000,
        ]);
        Course::create([
            "name" => "Безопасность систем",
            "description" => "Безопасность систем",
            "price" => 15000,
        ]);
        Course::create([
            "name" => "Веб-дизайн",
            "description" => "Веб-дизайн",
            "price" => 15000,
        ]);
    }
}
