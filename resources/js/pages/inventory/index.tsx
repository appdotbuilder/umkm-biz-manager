import React from 'react';
import { AppLayout } from '@/components/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/react';
import { Head } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';

interface InventoryItem {
    id: number;
    name: string;
    sku: string;
    type: string;
    quantity: number;
    purchase_price: number;
    selling_price: number | null;
    min_reorder_quantity: number;
    unit: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    items: {
        data: InventoryItem[];
        links: PaginationLink[];
        current_page: number;
        last_page: number;
        total: number;
    };
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Inventory', href: '/inventory' },
];

export default function InventoryIndex({ items }: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    };

    const getTypeLabel = (type: string) => {
        return type === 'raw_material' ? 'Raw Material' : 'Finished Product';
    };

    const getTypeIcon = (type: string) => {
        return type === 'raw_material' ? '🏭' : '📦';
    };

    const isLowStock = (item: InventoryItem) => {
        return item.quantity <= item.min_reorder_quantity;
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Inventory Management" />
            <div className="space-y-6 p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">Inventory Management</h1>
                        <p className="text-gray-600 mt-2">Manage your raw materials and finished products</p>
                    </div>
                    <Link href={route('inventory.create')}>
                        <Button className="bg-blue-600 hover:bg-blue-700">
                            📦 Add New Item
                        </Button>
                    </Link>
                </div>

                <div className="bg-white rounded-lg shadow overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-gray-200">
                            <thead className="bg-gray-50">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Item
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Type
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Stock
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Purchase Price
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Selling Price
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bg-white divide-y divide-gray-200">
                                {items.data.map((item) => (
                                    <tr key={item.id} className={isLowStock(item) ? 'bg-red-50' : ''}>
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <div className="flex items-center">
                                                <div>
                                                    <div className="text-sm font-medium text-gray-900 flex items-center">
                                                        {item.name}
                                                        {isLowStock(item) && (
                                                            <span className="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                                ⚠️ Low Stock
                                                            </span>
                                                        )}
                                                    </div>
                                                    <div className="text-sm text-gray-500">SKU: {item.sku}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {getTypeIcon(item.type)} {getTypeLabel(item.type)}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <div className="text-sm text-gray-900">
                                                {item.quantity} {item.unit}
                                            </div>
                                            <div className="text-sm text-gray-500">
                                                Min: {item.min_reorder_quantity} {item.unit}
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {formatCurrency(item.purchase_price)}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {item.selling_price ? formatCurrency(item.selling_price) : '-'}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div className="flex items-center space-x-2">
                                                <Link href={route('inventory.show', item.id)}>
                                                    <Button size="sm" variant="outline">View</Button>
                                                </Link>
                                                <Link href={route('inventory.edit', item.id)}>
                                                    <Button size="sm">Edit</Button>
                                                </Link>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    
                    {items.data.length === 0 && (
                        <div className="text-center py-12">
                            <div className="text-4xl mb-4">📦</div>
                            <h3 className="text-lg font-medium text-gray-900 mb-2">No inventory items found</h3>
                            <p className="text-gray-600 mb-4">Get started by adding your first inventory item.</p>
                            <Link href={route('inventory.create')}>
                                <Button>Add First Item</Button>
                            </Link>
                        </div>
                    )}
                </div>

                {/* Pagination would go here */}
                {items.data.length > 0 && (
                    <div className="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow">
                        <div className="flex-1 flex justify-between sm:hidden">
                            {/* Mobile pagination buttons */}
                        </div>
                        <div className="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p className="text-sm text-gray-700">
                                    Showing {((items.current_page - 1) * 20) + 1} to {Math.min(items.current_page * 20, items.total)} of {items.total} results
                                </p>
                            </div>
                            <div>
                                <span className="text-sm text-gray-500">Page {items.current_page} of {items.last_page}</span>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}