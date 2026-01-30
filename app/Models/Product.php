<?php
namespace App\Models;

class Product extends BaseModel {

    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
