<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('name', 'Electrónicos')->first();
        $clothing = Category::where('name', 'Ropa y Accesorios')->first();
        $home = Category::where('name', 'Hogar')->first();
        $office = Category::where('name', 'Oficina')->first();
        $food = Category::where('name', 'Alimentos y Bebidas')->first();

        $products = [
            // Electrónicos
            ['name' => 'Audífonos Bluetooth', 'code' => 'ELEC-001', 'description' => 'Audífonos inalámbricos con cancelación de ruido.', 'price' => 59.99, 'stock' => 25, 'stock_min' => 5, 'category_id' => $electronics->id],
            ['name' => 'Cargador USB-C 65W', 'code' => 'ELEC-002', 'description' => 'Cargador rápido compatible con laptops y smartphones.', 'price' => 35.50, 'stock' => 2, 'stock_min' => 10, 'category_id' => $electronics->id],
            ['name' => 'Mouse Inalámbrico', 'code' => 'ELEC-003', 'description' => 'Mouse ergonómico con conexión Bluetooth.', 'price' => 25.00, 'stock' => 0, 'stock_min' => 5, 'category_id' => $electronics->id],
            ['name' => 'Teclado Mecánico RGB', 'code' => 'ELEC-004', 'description' => 'Teclado mecánico con switches Cherry MX.', 'price' => 89.99, 'stock' => 15, 'stock_min' => 3, 'category_id' => $electronics->id],

            // Ropa
            ['name' => 'Camiseta Algodón Premium', 'code' => 'ROPA-001', 'description' => 'Camiseta de algodón orgánico, varios colores.', 'price' => 19.99, 'stock' => 50, 'stock_min' => 10, 'category_id' => $clothing->id],
            ['name' => 'Chaqueta Impermeable', 'code' => 'ROPA-002', 'description' => 'Chaqueta ligera resistente al agua.', 'price' => 79.99, 'stock' => 3, 'stock_min' => 5, 'category_id' => $clothing->id],
            ['name' => 'Zapatos Deportivos', 'code' => 'ROPA-003', 'description' => 'Zapatos para running con amortiguación.', 'price' => 120.00, 'stock' => 20, 'stock_min' => 8, 'category_id' => $clothing->id],

            // Hogar
            ['name' => 'Lámpara LED Inteligente', 'code' => 'HOG-001', 'description' => 'Lámpara WiFi con control por app y cambio de color.', 'price' => 45.00, 'stock' => 8, 'stock_min' => 5, 'category_id' => $home->id],
            ['name' => 'Set de Sartenes Antiadherentes', 'code' => 'HOG-002', 'description' => 'Juego de 3 sartenes con recubrimiento cerámico.', 'price' => 65.00, 'stock' => 12, 'stock_min' => 4, 'category_id' => $home->id],
            ['name' => 'Organizador de Escritorio', 'code' => 'HOG-003', 'description' => 'Organizador multiusos de bambú.', 'price' => 22.50, 'stock' => 0, 'stock_min' => 3, 'category_id' => $home->id],

            // Oficina
            ['name' => 'Silla Ergonómica', 'code' => 'OFI-001', 'description' => 'Silla de oficina ajustable con soporte lumbar.', 'price' => 299.99, 'stock' => 5, 'stock_min' => 2, 'category_id' => $office->id],
            ['name' => 'Papel Bond Carta (500 hojas)', 'code' => 'OFI-002', 'description' => 'Resma de papel bond tamaño carta 75g.', 'price' => 8.50, 'stock' => 4, 'stock_min' => 10, 'category_id' => $office->id],
            ['name' => 'Marcadores Permanentes (12 pz)', 'code' => 'OFI-003', 'description' => 'Set de marcadores permanentes punta fina.', 'price' => 12.00, 'stock' => 30, 'stock_min' => 6, 'category_id' => $office->id],

            // Alimentos
            ['name' => 'Café Molido Premium 500g', 'code' => 'ALI-001', 'description' => 'Café 100% arábica tostado medio.', 'price' => 14.99, 'stock' => 18, 'stock_min' => 5, 'category_id' => $food->id],
            ['name' => 'Aceite de Oliva Extra Virgen 1L', 'code' => 'ALI-002', 'description' => 'Aceite de oliva extra virgen prensado en frío.', 'price' => 16.50, 'stock' => 7, 'stock_min' => 5, 'category_id' => $food->id],
            ['name' => 'Agua Mineral Natural 12pk', 'code' => 'ALI-003', 'description' => 'Paquete de 12 botellas de agua mineral 500ml.', 'price' => 6.99, 'stock' => 1, 'stock_min' => 8, 'category_id' => $food->id],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
