import React from 'react';
import { AppLayout } from '@/components/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/react';
import { Head } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';

interface User {
    id: number;
    name: string;
    email: string;
    role: string;
}

interface Stats {
    total_customers?: number;
    total_sales?: number;
    total_revenue?: number;
    low_stock_items?: number;
    raw_materials?: number;
    finished_products?: number;
    my_sales?: number;
    my_revenue?: number;
    total_inventory?: number;
    recent_sales?: Array<{
        id: number;
        invoice_number: string;
        total_amount: number;
        customer?: { name: string };
        user?: { name: string };
        sale_date: string;
    }>;
    top_products?: Array<{
        name: string;
        total_sold: number;
    }>;
    low_stock_details?: Array<{
        name: string;
        quantity: number;
        min_reorder_quantity: number;
    }>;
}

interface Props {
    stats: Stats;
    user: User;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ stats, user }: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    };

    const getRoleIcon = (role: string) => {
        switch (role) {
            case 'admin': return '👑';
            case 'sales_staff': return '💼';
            case 'warehouse_staff': return '📦';
            default: return '👤';
        }
    };

    const getRoleLabel = (role: string) => {
        switch (role) {
            case 'admin': return 'Administrator';
            case 'sales_staff': return 'Sales Staff';
            case 'warehouse_staff': return 'Warehouse Staff';
            default: return 'User';
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="space-y-6 p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">Dashboard</h1>
                        <p className="text-gray-600 mt-2">
                            Welcome back, {user.name}! {getRoleIcon(user.role)} {getRoleLabel(user.role)}
                        </p>
                    </div>
                </div>

                {/* Quick Stats */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {user.role === 'admin' && (
                        <>
                            <div className="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-blue-100">Total Customers</p>
                                        <p className="text-3xl font-bold">{stats.total_customers || 0}</p>
                                    </div>
                                    <div className="text-4xl">👥</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-green-100">Total Sales</p>
                                        <p className="text-3xl font-bold">{stats.total_sales || 0}</p>
                                    </div>
                                    <div className="text-4xl">💰</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-purple-100">Total Revenue</p>
                                        <p className="text-2xl font-bold">{formatCurrency(stats.total_revenue || 0)}</p>
                                    </div>
                                    <div className="text-4xl">📊</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-red-500 to-red-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-red-100">Low Stock Items</p>
                                        <p className="text-3xl font-bold">{stats.low_stock_items || 0}</p>
                                    </div>
                                    <div className="text-4xl">⚠️</div>
                                </div>
                            </div>
                        </>
                    )}

                    {user.role === 'sales_staff' && (
                        <>
                            <div className="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-blue-100">Total Customers</p>
                                        <p className="text-3xl font-bold">{stats.total_customers || 0}</p>
                                    </div>
                                    <div className="text-4xl">👥</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-green-100">My Sales</p>
                                        <p className="text-3xl font-bold">{stats.my_sales || 0}</p>
                                    </div>
                                    <div className="text-4xl">💼</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-purple-100">My Revenue</p>
                                        <p className="text-2xl font-bold">{formatCurrency(stats.my_revenue || 0)}</p>
                                    </div>
                                    <div className="text-4xl">💰</div>
                                </div>
                            </div>
                        </>
                    )}

                    {user.role === 'warehouse_staff' && (
                        <>
                            <div className="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-blue-100">Total Inventory</p>
                                        <p className="text-3xl font-bold">{stats.total_inventory || 0}</p>
                                    </div>
                                    <div className="text-4xl">📦</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-orange-100">Raw Materials</p>
                                        <p className="text-3xl font-bold">{stats.raw_materials || 0}</p>
                                    </div>
                                    <div className="text-4xl">🏭</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-teal-500 to-teal-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-teal-100">Finished Products</p>
                                        <p className="text-3xl font-bold">{stats.finished_products || 0}</p>
                                    </div>
                                    <div className="text-4xl">📋</div>
                                </div>
                            </div>

                            <div className="bg-gradient-to-r from-red-500 to-red-600 rounded-lg p-6 text-white">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-red-100">Low Stock Items</p>
                                        <p className="text-3xl font-bold">{stats.low_stock_items || 0}</p>
                                    </div>
                                    <div className="text-4xl">⚠️</div>
                                </div>
                            </div>
                        </>
                    )}
                </div>

                {/* Quick Actions */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {(user.role === 'admin' || user.role === 'sales_staff') && (
                        <>
                            <Link href={route('sales.create')}>
                                <Button className="w-full h-20 text-lg bg-green-600 hover:bg-green-700">
                                    💰 Create New Sale
                                </Button>
                            </Link>
                            <Link href={route('customers.create')}>
                                <Button className="w-full h-20 text-lg bg-blue-600 hover:bg-blue-700">
                                    👤 Add Customer
                                </Button>
                            </Link>
                        </>
                    )}
                    
                    {(user.role === 'admin' || user.role === 'warehouse_staff') && (
                        <Link href={route('inventory.create')}>
                            <Button className="w-full h-20 text-lg bg-purple-600 hover:bg-purple-700">
                                📦 Add Inventory Item
                            </Button>
                        </Link>
                    )}
                </div>

                {/* Data Tables */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Sales */}
                    {stats.recent_sales && stats.recent_sales.length > 0 && (
                        <div className="bg-white rounded-lg shadow p-6">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold">Recent Sales</h3>
                                <Link href={route('sales.index')}>
                                    <Button variant="outline" size="sm">View All</Button>
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {stats.recent_sales.map((sale) => (
                                    <div key={sale.id} className="flex items-center justify-between py-2 border-b border-gray-100">
                                        <div>
                                            <p className="font-medium">{sale.invoice_number}</p>
                                            <p className="text-sm text-gray-600">
                                                {sale.customer?.name || 'Walk-in Customer'}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className="font-medium">{formatCurrency(sale.total_amount)}</p>
                                            <p className="text-sm text-gray-600">{sale.sale_date}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Top Products */}
                    {stats.top_products && stats.top_products.length > 0 && (
                        <div className="bg-white rounded-lg shadow p-6">
                            <h3 className="text-lg font-semibold mb-4">Top Selling Products</h3>
                            <div className="space-y-3">
                                {stats.top_products.map((product, index) => (
                                    <div key={index} className="flex items-center justify-between py-2">
                                        <div className="flex items-center">
                                            <span className="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-medium mr-3">
                                                {index + 1}
                                            </span>
                                            <span className="font-medium">{product.name}</span>
                                        </div>
                                        <span className="text-gray-600">{product.total_sold} sold</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Low Stock Items */}
                    {stats.low_stock_details && stats.low_stock_details.length > 0 && (
                        <div className="bg-white rounded-lg shadow p-6">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-red-600">Low Stock Alert</h3>
                                <Link href={route('inventory.index')}>
                                    <Button variant="outline" size="sm">Manage Inventory</Button>
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {stats.low_stock_details.map((item, index) => (
                                    <div key={index} className="flex items-center justify-between py-2 border-b border-gray-100">
                                        <div>
                                            <p className="font-medium">{item.name}</p>
                                            <p className="text-sm text-gray-600">
                                                Min reorder: {item.min_reorder_quantity}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <span className="px-2 py-1 bg-red-100 text-red-800 rounded-full text-sm">
                                                {item.quantity} left
                                            </span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}