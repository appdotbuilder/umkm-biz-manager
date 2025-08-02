import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

interface Props {
    canLogin: boolean;
    canRegister: boolean;
    [key: string]: unknown;
}

export default function Welcome({ canLogin, canRegister }: Props) {
    return (
        <>
            <Head title="UMKM Business Management System" />
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
                {/* Navigation */}
                <nav className="fixed top-0 w-full bg-white/90 backdrop-blur-sm shadow-sm z-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center h-16">
                            <div className="flex items-center">
                                <div className="text-2xl font-bold text-indigo-600">
                                    🏭 UMKM Manager
                                </div>
                            </div>
                            {canLogin && (
                                <div className="flex items-center gap-4">
                                    <Link
                                        href={route('login')}
                                        className="text-gray-700 hover:text-indigo-600 font-medium"
                                    >
                                        Log in
                                    </Link>
                                    {canRegister && (
                                        <Link href={route('register')}>
                                            <Button className="bg-indigo-600 hover:bg-indigo-700">
                                                Register
                                            </Button>
                                        </Link>
                                    )}
                                </div>
                            )}
                        </div>
                    </div>
                </nav>

                {/* Hero Section */}
                <div className="pt-20 pb-16">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center">
                            <h1 className="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                                🏭 <span className="text-indigo-600">UMKM</span> Business
                                <br />
                                Management System
                            </h1>
                            <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                                Complete manufacturing business management solution for small and medium enterprises.
                                Manage inventory, sales, customers, and finances with ease.
                            </p>
                            <div className="flex justify-center gap-4">
                                {canLogin && (
                                    <Link href={route('login')}>
                                        <Button size="lg" className="bg-indigo-600 hover:bg-indigo-700 text-lg px-8 py-3">
                                            Get Started →
                                        </Button>
                                    </Link>
                                )}
                                <Button size="lg" variant="outline" className="text-lg px-8 py-3">
                                    Watch Demo
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Features Section */}
                <div className="py-16 bg-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-4xl font-bold text-gray-900 mb-4">
                                Everything You Need to Run Your Manufacturing Business
                            </h2>
                            <p className="text-xl text-gray-600">
                                Streamline your operations with our comprehensive business management tools
                            </p>
                        </div>

                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {/* Inventory Management */}
                            <div className="bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">📦</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Inventory Management</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Track raw materials & finished products</li>
                                    <li>• Monitor stock levels & reorder points</li>
                                    <li>• Purchase & selling price tracking</li>
                                    <li>• Low-stock alerts & notifications</li>
                                </ul>
                            </div>

                            {/* Sales Recording */}
                            <div className="bg-gradient-to-br from-blue-50 to-sky-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">💰</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Sales Recording</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Record sales transactions</li>
                                    <li>• Multiple payment methods</li>
                                    <li>• Invoice generation & tracking</li>
                                    <li>• Sales analytics & reports</li>
                                </ul>
                            </div>

                            {/* Customer Management */}
                            <div className="bg-gradient-to-br from-purple-50 to-violet-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">👥</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Customer Management</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Store customer information</li>
                                    <li>• Track purchase history</li>
                                    <li>• Manage contact details</li>
                                    <li>• Customer status tracking</li>
                                </ul>
                            </div>

                            {/* Financial Reports */}
                            <div className="bg-gradient-to-br from-orange-50 to-amber-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">📊</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Financial Reports</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Double-entry bookkeeping</li>
                                    <li>• Automated journal entries</li>
                                    <li>• Balance sheet & P&L reports</li>
                                    <li>• Financial analytics</li>
                                </ul>
                            </div>

                            {/* User Management */}
                            <div className="bg-gradient-to-br from-pink-50 to-rose-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">🔐</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">User Management</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Multiple user roles</li>
                                    <li>• Admin, Sales & Warehouse staff</li>
                                    <li>• Role-based permissions</li>
                                    <li>• Secure access control</li>
                                </ul>
                            </div>

                            {/* Manufacturing Focus */}
                            <div className="bg-gradient-to-br from-teal-50 to-cyan-100 p-8 rounded-2xl">
                                <div className="text-4xl mb-4">⚙️</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Manufacturing Focus</h3>
                                <ul className="text-gray-700 space-y-2">
                                    <li>• Raw material tracking</li>
                                    <li>• Production workflow</li>
                                    <li>• Quality control measures</li>
                                    <li>• Manufacturing analytics</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {/* User Roles Section */}
                <div className="py-16 bg-gray-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-4xl font-bold text-gray-900 mb-4">
                                Built for Different User Roles
                            </h2>
                            <p className="text-xl text-gray-600">
                                Each user gets access to exactly what they need
                            </p>
                        </div>

                        <div className="grid md:grid-cols-3 gap-8">
                            <div className="bg-white p-8 rounded-2xl shadow-lg">
                                <div className="text-4xl mb-4">👑</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Admin</h3>
                                <p className="text-gray-600 mb-4">Full access to all modules and settings</p>
                                <ul className="text-gray-700 space-y-2 text-sm">
                                    <li>✓ Complete system access</li>
                                    <li>✓ User management</li>
                                    <li>✓ Financial reports</li>
                                    <li>✓ System configuration</li>
                                </ul>
                            </div>

                            <div className="bg-white p-8 rounded-2xl shadow-lg">
                                <div className="text-4xl mb-4">💼</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Sales Staff</h3>
                                <p className="text-gray-600 mb-4">Focus on sales and customer management</p>
                                <ul className="text-gray-700 space-y-2 text-sm">
                                    <li>✓ Sales recording</li>
                                    <li>✓ Customer management</li>
                                    <li>✓ Sales reports</li>
                                    <li>✓ Invoice generation</li>
                                </ul>
                            </div>

                            <div className="bg-white p-8 rounded-2xl shadow-lg">
                                <div className="text-4xl mb-4">📦</div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Warehouse Staff</h3>
                                <p className="text-gray-600 mb-4">Specialized in inventory management</p>
                                <ul className="text-gray-700 space-y-2 text-sm">
                                    <li>✓ Inventory tracking</li>
                                    <li>✓ Stock management</li>
                                    <li>✓ Reorder alerts</li>
                                    <li>✓ Product cataloging</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {/* CTA Section */}
                <div className="py-16 bg-indigo-600">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h2 className="text-4xl font-bold text-white mb-4">
                            Ready to Streamline Your Manufacturing Business?
                        </h2>
                        <p className="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                            Join hundreds of UMKM businesses that have transformed their operations with our system.
                        </p>
                        {canLogin && (
                            <div className="flex justify-center gap-4">
                                <Link href={route('register')}>
                                    <Button size="lg" className="bg-white text-indigo-600 hover:bg-gray-100 text-lg px-8 py-3">
                                        Start Free Trial
                                    </Button>
                                </Link>
                                <Link href={route('login')}>
                                    <Button size="lg" variant="outline" className="border-white text-white hover:bg-white hover:text-indigo-600 text-lg px-8 py-3">
                                        Sign In
                                    </Button>
                                </Link>
                            </div>
                        )}
                    </div>
                </div>

                {/* Footer */}
                <footer className="py-12 bg-gray-900 text-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <div className="text-2xl font-bold mb-4">🏭 UMKM Manager</div>
                        <p className="text-gray-400">
                            Empowering small and medium manufacturing enterprises with modern business management tools.
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}