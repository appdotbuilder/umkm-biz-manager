<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\InventoryItem
 *
 * @property int $id
 * @property string $name
 * @property string $sku
 * @property string $type
 * @property string|null $description
 * @property int $quantity
 * @property float $purchase_price
 * @property float|null $selling_price
 * @property int $min_reorder_quantity
 * @property string $unit
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SaleItem> $saleItems
 * @property-read int|null $sale_items_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereSku($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem wherePurchasePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereSellingPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereMinReorderQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem lowStock()
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem rawMaterials()
 * @method static \Illuminate\Database\Eloquent\Builder|InventoryItem finishedProducts()
 * @method static \Database\Factories\InventoryItemFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class InventoryItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'sku',
        'type',
        'description',
        'quantity',
        'purchase_price',
        'selling_price',
        'min_reorder_quantity',
        'unit',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'quantity' => 'integer',
        'min_reorder_quantity' => 'integer',
    ];

    /**
     * Get the sale items for this inventory item.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Scope a query to only include items with low stock.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= min_reorder_quantity');
    }

    /**
     * Scope a query to only include raw materials.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRawMaterials($query)
    {
        return $query->where('type', 'raw_material');
    }

    /**
     * Scope a query to only include finished products.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFinishedProducts($query)
    {
        return $query->where('type', 'finished_product');
    }
}