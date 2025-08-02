<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create sample customers
        $customers = [
            [
                'name' => 'PT. Maju Jaya',
                'email' => 'contact@majujaya.com',
                'phone' => '021-1234567',
                'company' => 'PT. Maju Jaya',
                'address' => 'Jl. Industri No. 123, Jakarta',
                'status' => 'active',
            ],
            [
                'name' => 'CV. Sukses Mandiri',
                'email' => 'info@suksesmandiri.com',
                'phone' => '021-7654321',
                'company' => 'CV. Sukses Mandiri',
                'address' => 'Jl. Perdagangan No. 456, Bandung',
                'status' => 'active',
            ],
            [
                'name' => 'Toko Berkah',
                'email' => 'toko@berkah.com',
                'phone' => '0274-123456',
                'company' => 'Toko Berkah',
                'address' => 'Jl. Malioboro No. 789, Yogyakarta',
                'status' => 'active',
            ],
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        // Create sample inventory items
        $inventoryItems = [
            // Raw Materials
            [
                'name' => 'Steel Sheet 1mm',
                'sku' => 'RM-001',
                'type' => 'raw_material',
                'description' => 'High quality steel sheet for manufacturing',
                'quantity' => 100,
                'purchase_price' => 150000,
                'selling_price' => null,
                'min_reorder_quantity' => 20,
                'unit' => 'sheet',
            ],
            [
                'name' => 'Aluminum Rod 10mm',
                'sku' => 'RM-002',
                'type' => 'raw_material',
                'description' => 'Aluminum rod for components',
                'quantity' => 15, // Low stock
                'purchase_price' => 75000,
                'selling_price' => null,
                'min_reorder_quantity' => 25,
                'unit' => 'meter',
            ],
            [
                'name' => 'Plastic Pellets',
                'sku' => 'RM-003',
                'type' => 'raw_material',
                'description' => 'High-grade plastic pellets',
                'quantity' => 500,
                'purchase_price' => 25000,
                'selling_price' => null,
                'min_reorder_quantity' => 100,
                'unit' => 'kg',
            ],
            
            // Finished Products
            [
                'name' => 'Metal Component A',
                'sku' => 'FP-001',
                'type' => 'finished_product',
                'description' => 'Precision metal component',
                'quantity' => 50,
                'purchase_price' => 200000,
                'selling_price' => 300000,
                'min_reorder_quantity' => 10,
                'unit' => 'pcs',
            ],
            [
                'name' => 'Plastic Housing',
                'sku' => 'FP-002',
                'type' => 'finished_product',
                'description' => 'Durable plastic housing',
                'quantity' => 5, // Low stock
                'purchase_price' => 50000,
                'selling_price' => 85000,
                'min_reorder_quantity' => 15,
                'unit' => 'pcs',
            ],
            [
                'name' => 'Assembly Kit Pro',
                'sku' => 'FP-003',
                'type' => 'finished_product',
                'description' => 'Complete assembly kit',
                'quantity' => 25,
                'purchase_price' => 400000,
                'selling_price' => 650000,
                'min_reorder_quantity' => 5,
                'unit' => 'set',
            ],
        ];

        foreach ($inventoryItems as $itemData) {
            InventoryItem::create($itemData);
        }

        // Create sample sales
        $adminUser = User::where('role', 'admin')->first();
        $salesUser = User::where('role', 'sales_staff')->first();
        $customers = Customer::all();
        $finishedProducts = InventoryItem::finishedProducts()->get();

        // Create sample sales records
        $salesData = [
            [
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0001',
                'customer_id' => $customers[0]->id,
                'user_id' => $salesUser->id,
                'sale_date' => now()->subDays(2),
                'subtotal' => 900000,
                'tax_amount' => 90000,
                'total_amount' => 990000,
                'payment_method' => 'bank_transfer',
                'status' => 'completed',
                'notes' => 'Bulk order for Q1 production',
                'items' => [
                    ['inventory_item_id' => $finishedProducts[0]->id, 'quantity' => 3, 'unit_price' => 300000],
                ]
            ],
            [
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0002',
                'customer_id' => $customers[1]->id,
                'user_id' => $adminUser->id,
                'sale_date' => now()->subDays(1),
                'subtotal' => 1300000,
                'tax_amount' => 130000,
                'total_amount' => 1430000,
                'payment_method' => 'cash',
                'status' => 'completed',
                'notes' => 'Regular monthly order',
                'items' => [
                    ['inventory_item_id' => $finishedProducts[2]->id, 'quantity' => 2, 'unit_price' => 650000],
                ]
            ],
        ];

        foreach ($salesData as $saleData) {
            $items = $saleData['items'];
            unset($saleData['items']);
            
            $sale = Sale::create($saleData);
            
            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'inventory_item_id' => $item['inventory_item_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
                
                // Update inventory
                $inventoryItem = InventoryItem::find($item['inventory_item_id']);
                $inventoryItem->decrement('quantity', $item['quantity']);
            }
        }
    }
}