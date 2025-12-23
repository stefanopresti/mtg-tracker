import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import {
    HomeIcon,
    RectangleStackIcon,
    RectangleGroupIcon,
    HeartIcon,
    UserCircleIcon,
    Bars3Icon,
    XMarkIcon
} from '@heroicons/react/24/outline';

export default function AuthenticatedLayout({ children }) {
    const { auth } = usePage().props;
    const [sidebarOpen, setSidebarOpen] = useState(false);

    const navigation = [
        { name: 'Dashboard', href: route('dashboard'), icon: HomeIcon },
        { name: 'Collection', href: route('collection.index'), icon: RectangleStackIcon },
        { name: 'Decks', href: route('decks.index'), icon: RectangleGroupIcon },
        { name: 'Wishlist', href: route('wishlist.index'), icon: HeartIcon },
    ];

    return (
        <div className="min-h-screen bg-gray-50">
            {/* Mobile sidebar */}
            <div className={`fixed inset-0 z-50 lg:hidden ${sidebarOpen ? '' : 'hidden'}`}>
                <div className="fixed inset-0 bg-gray-900/80" onClick={() => setSidebarOpen(false)} />
                <div className="fixed inset-y-0 left-0 w-64 bg-white">
                    <div className="flex items-center justify-between p-4 border-b">
                        <span className="text-xl font-bold">MTG Tracker</span>
                        <button onClick={() => setSidebarOpen(false)}>
                            <XMarkIcon className="w-6 h-6" />
                        </button>
                    </div>
                    <nav className="p-4 space-y-1">
                        {navigation.map((item) => (
                            <Link
                                key={item.name}
                                href={item.href}
                                className="flex items-center px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100"
                            >
                                <item.icon className="w-5 h-5 mr-3" />
                                {item.name}
                            </Link>
                        ))}
                    </nav>
                </div>
            </div>

            {/* Desktop sidebar */}
            <div className="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-64 lg:flex-col">
                <div className="flex flex-col flex-grow bg-white border-r">
                    <div className="flex items-center h-16 px-6 border-b">
                        <span className="text-xl font-bold text-gray-900">MTG Tracker</span>
                    </div>
                    <nav className="flex-1 p-4 space-y-1">
                        {navigation.map((item) => (
                            <Link
                                key={item.name}
                                href={item.href}
                                className="flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900"
                            >
                                <item.icon className="w-5 h-5 mr-3 text-gray-500" />
                                {item.name}
                            </Link>
                        ))}
                    </nav>
                    <div className="p-4 border-t">
                        <div className="flex items-center">
                            <UserCircleIcon className="w-8 h-8 text-gray-400" />
                            <div className="ml-3">
                                <p className="text-sm font-medium text-gray-700">{auth.user.name}</p>
                                <Link
                                    href={route('profile.edit')}
                                    className="text-xs text-gray-500 hover:text-gray-700"
                                >
                                    View profile
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Main content */}
            <div className="lg:pl-64">
                {/* Mobile header */}
                <div className="sticky top-0 z-40 flex items-center h-16 px-4 bg-white border-b lg:hidden">
                    <button
                        onClick={() => setSidebarOpen(true)}
                        className="text-gray-500 hover:text-gray-700"
                    >
                        <Bars3Icon className="w-6 h-6" />
                    </button>
                    <span className="ml-4 text-xl font-bold">MTG Tracker</span>
                </div>

                {/* Page content */}
                <main className="py-10">
                    <div className="px-4 sm:px-6 lg:px-8">
                        {children}
                    </div>
                </main>
            </div>
        </div>
    );
}
