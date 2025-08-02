<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InventoryItem>
 */
class InventoryItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\InventoryItem>
     */
    protected $model = InventoryItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['raw_material', 'finished_product']);
        $purchasePrice = fake()->numberBetween(10000, 500000);
        $sellingPrice = $type === 'finished_product' ? $purchasePrice * fake()->randomFloat(2, 1.2, 2.5) : null;

        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->bothify('??-###')),
            'type' => $type,
            'description' => fake()->optional()->sentence(),
            'quantity' => fake()->numberBetween(0, 200),
            'purchase_price' => $purchasePrice,
            'selling_price' => $sellingPrice,
            'min_reorder_quantity' => fake()->numberBetween(5, 50),
            'unit' => fake()->randomElement(['pcs', 'kg', 'meter', 'liter', 'sheet']),
        ];
    }

    /**
     * Indicate that the item is a raw material.
     */
    public function rawMaterial(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'raw_material',
            'selling_price' => null,
        ]);
    }

    /**
     * Indicate that the item is a finished product.
     */
    public function finishedProduct(): static
    {
        return $this->state(function (array $attributes) {
            $purchasePrice = $attributes['purchase_price'] ?? fake()->numberBetween(10000, 500000);
            return [
                'type' => 'finished_product',
                'selling_price' => $purchasePrice * fake()->randomFloat(2, 1.2, 2.5),
            ];
        });
    }

    /**
     * Indicate that the item has low stock.
     */
    public function lowStock(): static
    {
        return $this->state(function (array $attributes) {
            $minReorder = $attributes['min_reorder_quantity'] ?? fake()->numberBetween(5, 50);
            return [
                'quantity' => fake()->numberBetween(0, $minReorder),
            ];
        });
    }
}