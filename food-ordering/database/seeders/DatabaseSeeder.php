<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Nạp dữ liệu mẫu tiếng Việt đầy đủ cho 15 bảng từ file SQL chuẩn
     */
    public function run(): void
    {
        $sqlPath = base_path('../database/food_ordering.sql');
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Chỉ thực thi phần INSERT dữ liệu mẫu từ sau dòng SET FOREIGN_KEY_CHECKS = 1;
            $parts = explode('SET FOREIGN_KEY_CHECKS = 1;', $sql);
            if (isset($parts[1])) {
                DB::unprepared($parts[1]);
            }
        }
    }
}
