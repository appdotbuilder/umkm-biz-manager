<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:inventory_items,sku,' . $this->route('inventoryItem')->id,
            'type' => 'required|in:raw_material,finished_product',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'min_reorder_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Item name is required.',
            'sku.required' => 'SKU is required.',
            'sku.unique' => 'This SKU is already in use by another item.',
            'type.required' => 'Item type is required.',
            'type.in' => 'Item type must be either raw material or finished product.',
            'quantity.required' => 'Quantity is required.',
            'quantity.min' => 'Quantity cannot be negative.',
            'purchase_price.required' => 'Purchase price is required.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            'selling_price.min' => 'Selling price cannot be negative.',
            'min_reorder_quantity.required' => 'Minimum reorder quantity is required.',
            'min_reorder_quantity.min' => 'Minimum reorder quantity cannot be negative.',
            'unit.required' => 'Unit is required.',
        ];
    }
}