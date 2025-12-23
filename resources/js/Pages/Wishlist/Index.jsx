import { Head } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge';
import CardGrid from '@/Components/Cards/CardGrid';
import { PlusIcon, HeartIcon } from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';

export default function WishlistIndex({ wishlists }) {
    return (
        <AuthenticatedLayout>
            <Head title="Wishlist" />

            <div className="space-y-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">My Wishlist</h1>
                        <p className="mt-2 text-gray-600">
                            Cards you want to acquire
                        </p>
                    </div>
                    <Button>
                        <PlusIcon className="w-5 h-5 mr-2" />
                        Add Cards
                    </Button>
                </div>

                {/* Wishlists */}
                {wishlists.length > 0 ? (
                    <div className="space-y-6">
                        {wishlists.map((wishlist) => (
                            <Card key={wishlist.id}>
                                <CardHeader>
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <CardTitle>{wishlist.name}</CardTitle>
                                            <CardDescription>
                                                {wishlist.items.length} items • Total value: {formatPrice(wishlist.total_value)}
                                            </CardDescription>
                                        </div>
                                    </div>
                                </CardHeader>
                                <CardContent>
                                    <CardGrid
                                        cards={wishlist.items.map(item => ({
                                            ...item,
                                            card: {
                                                ...item.card,
                                                _priority: item.priority,
                                                _within_budget: item.within_budget,
                                                _deck: item.deck,
                                            }
                                        }))}
                                    />
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                ) : (
                    <Card>
                        <CardContent className="py-12">
                            <div className="text-center">
                                <HeartIcon className="w-12 h-12 mx-auto text-gray-400" />
                                <h3 className="mt-2 text-sm font-medium text-gray-900">No wishlist items</h3>
                                <p className="mt-1 text-sm text-gray-500">
                                    Start adding cards you want to acquire.
                                </p>
                                <div className="mt-6">
                                    <Button>
                                        <PlusIcon className="w-5 h-5 mr-2" />
                                        Add Cards
                                    </Button>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
