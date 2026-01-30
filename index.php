<?php
// Load Composer autoload
require 'vendor/autoload.php';

// Khởi tạo Faker
$faker = Faker\Factory::create();

// In dữ liệu giả
echo "<h2>Thông tin người dùng</h2>";
echo "Tên: " . $faker->name . "<br>";
echo "Địa chỉ: " . $faker->address . "<br>";
echo "Email: " . $faker->email . "<br>";

use App\Models\Student;

$sv = new Student();
echo $sv->getInfo();

use App\Controllers\HomeController;
use App\Controllers\ProductController;

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;

    case 'products':
        (new ProductController())->index();
        break;

    default:
        echo "404 - Page Not Found";
}