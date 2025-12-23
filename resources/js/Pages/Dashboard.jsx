import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import {
    RectangleStackIcon,
    RectangleGroupIcon,
    HeartIcon,
    CurrencyDollarIcon
} from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';

export default function Dashboard({ stats, recent_decks }) {
    const quickStats = [
        {
            name: 'Total Cards',
            value: stats.collection.total_cards.toLocaleString(),
            icon: RectangleStackIcon,
            color: 'text-blue-600',
            bg: 'bg-blue-100',
        },
        {
            name: 'Collection Value',
            value: formatPrice(stats.collection.total_value_usd),
            icon: CurrencyDollarIcon,
            color: 'text-green-600',
            bg: 'bg-green-100',
        },
        {
            name: 'Active Decks',
            value: stats.total_decks,
            icon: RectangleGroupIcon,
            color: 'text-purple-600',
            bg: 'bg-purple-100',
        },
        {
            name: 'Wishlist Items',
            value: stats.wishlist_items,
            icon: HeartIcon,
            color: 'text-red-600',
            bg: 'bg-red-100',
        },
    ];

    return (
        <AuthenticatedLayout>
            <Head title="Dashboard" />

            <div className="space-y-8">
                {/* Header */}
                <div>
                    <h1 className="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p className="mt-2 text-gray-600">Welcome back! Here's an overview of your collection.</p>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    {quickStats.map((stat) => (
                        <Card key={stat.name}>
                            <CardContent className="p-6">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-medium text-gray-600">{stat.name}</p>
                                        <p className="mt-2 text-3xl font-bold text-gray-900">{stat.value}</p>
                                    </div>
                                    <div className={`p-3 rounded-full ${stat.bg}`}>
                                        <stat.icon className={`w-6 h-6 ${stat.color}`} />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {/* Recent Decks */}
                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <div>
                                <CardTitle>Recent Decks</CardTitle>
                                <CardDescription>Your most recently updated decks</CardDescription>
                            </div>
                            <Link href={route('decks.index')}>
                                <Button variant="outline">View All</Button>
                            </Link>
                        </div>
                    </CardHeader>
                    <CardContent>
                        {recent_decks.length > 0 ? (
                            <div className="space-y-4">
                                {recent_decks.map((deck) => (
                                    <Link
                                        key={deck.id}
                                        href={route('decks.show', deck.id)}
                                        className="block p-4 transition-colors border rounded-lg hover:bg-gray-50"
                                    >
                                        <div className="flex items-center justify-between">
                                            <div>
                                                <h3 className="font-semibold text-gray-900">{deck.name}</h3>
                                                <div className="flex items-center gap-2 mt-1">
                                                    {deck.format && (
                                                        <span className="px-2 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded">
                                                            {deck.format.toUpperCase()}
                                                        </span>
                                                    )}
                                                    <span className="text-sm text-gray-500">
                                                        {deck.card_count} cards
                                                    </span>
                                                </div>
                                            </div>
                                            <div className="text-right">
                                                <p className="text-sm font-medium text-gray-900">
                                                    {formatPrice(deck.value_usd)}
                                                </p>
                                                <p className="text-sm text-gray-500">
                                                    {deck.completion.toFixed(0)}% complete
                                                </p>
                                            </div>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        ) : (
                            <div className="py-12 text-center">
                                <RectangleGroupIcon className="w-12 h-12 mx-auto text-gray-400" />
                                <h3 className="mt-2 text-sm font-medium text-gray-900">No decks yet</h3>
                                <p className="mt-1 text-sm text-gray-500">Get started by creating a new deck.</p>
                                <div className="mt-6">
                                    <Link href={route('decks.create')}>
                                        <Button>Create Deck</Button>
                                    </Link>
                                </div>
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Quick Actions */}
                <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <Link href={route('collection.index')}>
                        <Card className="transition-shadow cursor-pointer hover:shadow-lg">
                            <CardContent className="p-6">
                                <RectangleStackIcon className="w-8 h-8 mb-4 text-blue-600" />
                                <h3 className="font-semibold text-gray-900">View Collection</h3>
                                <p className="mt-1 text-sm text-gray-500">Browse and manage your cards</p>
                            </CardContent>
                        </Card>
                    </Link>

                    <Link href={route('decks.create')}>
                        <Card className="transition-shadow cursor-pointer hover:shadow-lg">
                            <CardContent className="p-6">
                                <RectangleGroupIcon className="w-8 h-8 mb-4 text-purple-600" />
                                <h3 className="font-semibold text-gray-900">Build a Deck</h3>
                                <p className="mt-1 text-sm text-gray-500">Start building a new deck</p>
                            </CardContent>
                        </Card>
                    </Link>

                    <Link href={route('wishlist.index')}>
                        <Card className="transition-shadow cursor-pointer hover:shadow-lg">
                            <CardContent className="p-6">
                                <HeartIcon className="w-8 h-8 mb-4 text-red-600" />
                                <h3 className="font-semibold text-gray-900">Wishlist</h3>
                                <p className="mt-1 text-sm text-gray-500">Track cards you want to acquire</p>
                            </CardContent>
                        </Card>
                    </Link>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
