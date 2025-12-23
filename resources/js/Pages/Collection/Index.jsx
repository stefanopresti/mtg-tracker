import { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';  // ← Add usePage
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import CardGrid from '@/Components/Cards/CardGrid';
import CardSearch from '@/Components/Cards/CardSearch';
import AddToCollectionModal from '@/Components/Cards/AddToCollectionModal';
import { PlusIcon } from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';

export default function CollectionIndex({ collection, stats, filters }) {
    const { flash } = usePage().props;  // ← Get flash messages
    const [showAddModal, setShowAddModal] = useState(false);
    const [selectedCard, setSelectedCard] = useState(null);

    const handleCardSelect = (card) => {
        setSelectedCard(card);
        setShowAddModal(true);
    };

    const handleCardClick = (card) => {
        // TODO: Open card details modal
        console.log('Card clicked:', card);
    };

    return (
        <AuthenticatedLayout>
            <Head title="Collection" />

            <div className="space-y-6">
                {/* Success Message */}
                {flash?.success && (
                    <div className="p-4 border border-green-200 rounded-lg bg-green-50">
                        <p className="text-sm text-green-600">{flash.success}</p>
                    </div>
                )}

                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">My Collection</h1>
                        <p className="mt-2 text-gray-600">
                            {stats.unique_cards} unique cards • {stats.total_cards} total cards
                        </p>
                    </div>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 gap-6 md:grid-cols-4">
                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Total Cards</p>
                            <p className="mt-2 text-3xl font-bold text-gray-900">
                                {stats.total_cards.toLocaleString()}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Unique Cards</p>
                            <p className="mt-2 text-3xl font-bold text-gray-900">
                                {stats.unique_cards.toLocaleString()}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Total Value</p>
                            <p className="mt-2 text-3xl font-bold text-green-600">
                                {formatPrice(stats.total_value_usd)}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Foil Cards</p>
                            <p className="mt-2 text-3xl font-bold text-gray-900">
                                {stats.foil_cards || 0}
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Add Card Search */}
                <Card>
                    <CardHeader>
                        <CardTitle>Add Cards to Collection</CardTitle>
                        <CardDescription>Search for cards to add to your collection</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <CardSearch
                            onCardSelect={handleCardSelect}
                            placeholder="Search for cards to add..."
                        />
                    </CardContent>
                </Card>

                {/* Card Grid */}
                <Card>
                    <CardHeader>
                        <CardTitle>Your Cards</CardTitle>
                        <CardDescription>Browse your collection</CardDescription>
                    </CardHeader>
                    <CardContent className="p-6">
                        <CardGrid cards={collection} onCardClick={handleCardClick} />
                    </CardContent>
                </Card>
            </div>

            {/* Add to Collection Modal */}
            {showAddModal && selectedCard && (
                <AddToCollectionModal
                    card={selectedCard}
                    onClose={() => {
                        setShowAddModal(false);
                        setSelectedCard(null);
                    }}
                />
            )}
        </AuthenticatedLayout>
    );
}
