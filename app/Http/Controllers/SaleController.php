<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\InventoryItem;
use Inertia\Inertia;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::with(['customer', 'user', 'saleItems.inventoryItem'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('sales/index', [
            'sales' => $sales
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::active()->orderBy('name')->get();
        $inventoryItems = InventoryItem::finishedProducts()
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return Inertia::render('sales/create', [
            'customers' => $customers,
            'inventoryItems' => $inventoryItems
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSaleRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['invoice_number'] = $this->generateInvoiceNumber();

        $sale = Sale::create($data);

        // Create sale items
        if (isset($data['items'])) {
            foreach ($data['items'] as $item) {
                $sale->saleItems()->create([
                    'inventory_item_id' => $item['inventory_item_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);

                // Update inventory quantity
                $inventoryItem = InventoryItem::find($item['inventory_item_id']);
                $inventoryItem->decrement('quantity', $item['quantity']);
            }
        }

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'saleItems.inventoryItem']);

        return Inertia::render('sales/show', [
            'sale' => $sale
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $customers = Customer::active()->orderBy('name')->get();
        $inventoryItems = InventoryItem::finishedProducts()->orderBy('name')->get();
        $sale->load(['saleItems.inventoryItem']);

        return Inertia::render('sales/edit', [
            'sale' => $sale,
            'customers' => $customers,
            'inventoryItems' => $inventoryItems
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSaleRequest $request, Sale $sale)
    {
        $sale->update($request->validated());

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        // Restore inventory quantities
        foreach ($sale->saleItems as $saleItem) {
            $inventoryItem = InventoryItem::find($saleItem->inventory_item_id);
            $inventoryItem->increment('quantity', $saleItem->quantity);
        }

        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully.');
    }

    /**
     * Generate a unique invoice number.
     *
     * @return string
     */
    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $lastSale = Sale::where('invoice_number', 'like', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad((string) $newNumber, 4, '0', STR_PAD_LEFT);
    }
}