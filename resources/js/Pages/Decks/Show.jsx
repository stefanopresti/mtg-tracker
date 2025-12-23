import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge';
import CardGrid from '@/Components/Cards/CardGrid';
import ManaSymbol from '@/Components/Cards/ManaSymbol';
import CardSearch from '@/Components/Cards/CardSearch';
import AddCardToDeckModal from '@/Components/Decks/AddCardToDeckModal';
import {
    PencilIcon,
    TrashIcon,
    PlusIcon,
    ChartBarIcon,
} from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';

export default function DecksShow({ deck, formats }) {
    const [activeTab, setActiveTab] = useState('mainboard');
    const [showAddCardModal, setShowAddCardModal] = useState(false);
    const [selectedCard, setSelectedCard] = useState(null);

    const handleDelete = () => {
        if (confirm('Are you sure you want to delete this deck?')) {
            router.delete(route('decks.destroy', deck.id));
        }
    };

    const handleCardSelect = (card) => {
        setSelectedCard(card);
        setShowAddCardModal(true);
    };

    const tabs = [
        { id: 'mainboard', name: 'Mainboard', count: deck.mainboard?.length || 0 },
        { id: 'sideboard', name: 'Sideboard', count: deck.sideboard?.length || 0 },
        { id: 'commander', name: 'Commander', count: deck.commander?.length || 0 },
        { id: 'stats', name: 'Statistics', icon: ChartBarIcon },
    ];

    return (
        <AuthenticatedLayout>
            <Head title={deck.name} />

            <div className="space-y-6">
                {/* Header */}
                <div className="flex items-start justify-between">
                    <div className="flex-1">
                        <div className="flex items-center gap-3">
                            <h1 className="text-3xl font-bold text-gray-900">{deck.name}</h1>
                            {deck.color_identity && deck.color_identity.length > 0 && (
                                <div className="flex gap-1">
                                    {deck.color_identity.map((color) => (
                                        <ManaSymbol key={color} symbol={color} size="lg" />
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="flex items-center gap-2 mt-2">
                            {deck.format && (
                                <Badge variant="outline">{deck.format.toUpperCase()}</Badge>
                            )}
                            {deck.tags && deck.tags.map((tag) => (
                                <Badge key={tag} variant="secondary">{tag}</Badge>
                            ))}
                        </div>

                        {deck.description && (
                            <p className="mt-3 text-gray-600">{deck.description}</p>
                        )}
                    </div>

                    <div className="flex gap-2">
                        <Link href={route('decks.edit', deck.id)}>
                            <Button variant="outline">
                                <PencilIcon className="w-4 h-4 mr-2" />
                                Edit
                            </Button>
                        </Link>
                        <Button variant="destructive" onClick={handleDelete}>
                            <TrashIcon className="w-4 h-4 mr-2" />
                            Delete
                        </Button>
                    </div>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 gap-6 md:grid-cols-4">
                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Total Cards</p>
                            <p className="mt-2 text-3xl font-bold text-gray-900">
                                {deck.stats.total_cards}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Deck Value</p>
                            <p className="mt-2 text-3xl font-bold text-green-600">
                                {formatPrice(deck.stats.value_usd)}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Completion</p>
                            <p className="mt-2 text-3xl font-bold text-gray-900">
                                {deck.stats.completion.toFixed(0)}%
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardContent className="p-6">
                            <p className="text-sm font-medium text-gray-600">Missing Cards</p>
                            <p className="mt-2 text-3xl font-bold text-orange-600">
                                {deck.stats.missing_cards}
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Tabs */}
                <Card>
                    <CardHeader className="border-b">
                        <div className="flex items-center justify-between">
                            <div className="flex gap-4">
                                {tabs.map((tab) => (
                                    <button
                                        key={tab.id}
                                        onClick={() => setActiveTab(tab.id)}
                                        className={`pb-2 px-1 border-b-2 transition-colors ${activeTab === tab.id
                                            ? 'border-primary text-primary font-medium'
                                            : 'border-transparent text-gray-500 hover:text-gray-700'
                                            }`}
                                    >
                                        <span className="flex items-center gap-2">
                                            {tab.icon && <tab.icon className="w-5 h-5" />}
                                            {tab.name}
                                            {tab.count !== undefined && (
                                                <Badge variant="secondary">{tab.count}</Badge>
                                            )}
                                        </span>
                                    </button>
                                ))}
                            </div>

                            {activeTab !== 'stats' && (
                                <div className="space-y-4">
                                    <CardSearch
                                        onCardSelect={handleCardSelect}
                                        placeholder="Search cards to add to deck..."
                                    />
                                </div>
                            )}
                        </div>
                    </CardHeader>

                    <CardContent className="p-6">
                        {activeTab === 'mainboard' && (
                            <CardGrid cards={deck.mainboard} />
                        )}

                        {activeTab === 'sideboard' && (
                            <CardGrid cards={deck.sideboard} />
                        )}

                        {activeTab === 'commander' && (
                            <CardGrid cards={deck.commander} />
                        )}

                        {activeTab === 'stats' && (
                            <div className="space-y-6">
                                {/* Mana Curve */}
                                <div>
                                    <h3 className="mb-4 text-lg font-semibold">Mana Curve</h3>
                                    <div className="flex items-end h-48 gap-2">
                                        {Object.entries(deck.stats.mana_curve || {}).map(([cmc, count]) => (
                                            <div key={cmc} className="flex flex-col items-center flex-1">
                                                <div className="w-full rounded-t bg-primary" style={{ height: `${(count / Math.max(...Object.values(deck.stats.mana_curve || {}))) * 100}%` }}>
                                                    <div className="py-1 text-sm font-semibold text-center text-white">
                                                        {count}
                                                    </div>
                                                </div>
                                                <div className="mt-2 text-sm font-medium text-gray-600">
                                                    {cmc}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                {/* Card Types */}
                                <div>
                                    <h3 className="mb-4 text-lg font-semibold">Card Types</h3>
                                    <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                                        {Object.entries(deck.stats.card_types || {}).map(([type, count]) => (
                                            <Card key={type}>
                                                <CardContent className="p-4">
                                                    <p className="text-sm text-gray-600">{type}</p>
                                                    <p className="text-2xl font-bold text-gray-900">{count}</p>
                                                </CardContent>
                                            </Card>
                                        ))}
                                    </div>
                                </div>

                                {/* Average CMC */}
                                <Card>
                                    <CardContent className="p-6">
                                        <p className="text-sm font-medium text-gray-600">Average Mana Value</p>
                                        <p className="mt-2 text-4xl font-bold text-gray-900">
                                            {deck.stats.average_cmc || 0}
                                        </p>
                                    </CardContent>
                                </Card>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
            {showAddCardModal && selectedCard && (
                <AddCardToDeckModal
                    deck={deck}
                    card={selectedCard}
                    onClose={() => {
                        setShowAddCardModal(false);
                        setSelectedCard(null);
                    }}
                />
            )}
        </AuthenticatedLayout>
    );

}
