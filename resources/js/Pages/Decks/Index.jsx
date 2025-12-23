import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge';
import { PlusIcon, RectangleGroupIcon } from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';
import ManaSymbol from '@/Components/Cards/ManaSymbol';

export default function DecksIndex({ decks }) {
    return (
        <AuthenticatedLayout>
            <Head title="Decks" />

            <div className="space-y-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">My Decks</h1>
                        <p className="mt-2 text-gray-600">
                            {decks.length} {decks.length === 1 ? 'deck' : 'decks'}
                        </p>
                    </div>
                    <Link href={route('decks.create')}>
                        <Button>
                            <PlusIcon className="w-5 h-5 mr-2" />
                            New Deck
                        </Button>
                    </Link>
                </div>

                {/* Decks Grid */}
                {decks.length > 0 ? (
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {decks.map((deck) => (
                            <Link key={deck.id} href={route('decks.show', deck.id)}>
                                <Card className="transition-all cursor-pointer hover:shadow-lg hover:scale-[1.02]">
                                    <CardHeader>
                                        <div className="flex items-start justify-between">
                                            <div className="flex-1">
                                                <CardTitle className="line-clamp-1">{deck.name}</CardTitle>
                                                <CardDescription className="mt-1">
                                                    {deck.format && (
                                                        <Badge variant="outline" className="mr-2">
                                                            {deck.format.toUpperCase()}
                                                        </Badge>
                                                    )}
                                                    {deck.card_count} cards
                                                </CardDescription>
                                            </div>

                                            {/* Color Identity */}
                                            {deck.color_identity && deck.color_identity.length > 0 && (
                                                <div className="flex gap-1">
                                                    {deck.color_identity.map((color) => (
                                                        <ManaSymbol key={color} symbol={color} size="sm" />
                                                    ))}
                                                </div>
                                            )}
                                        </div>
                                    </CardHeader>
                                    <CardContent>
                                        {/* Stats */}
                                        <div className="space-y-3">
                                            <div className="flex items-center justify-between text-sm">
                                                <span className="text-gray-600">Value</span>
                                                <span className="font-semibold text-green-600">
                                                    {formatPrice(deck.value_usd)}
                                                </span>
                                            </div>

                                            <div className="flex items-center justify-between text-sm">
                                                <span className="text-gray-600">Completion</span>
                                                <span className="font-semibold">
                                                    {deck.completion.toFixed(0)}%
                                                </span>
                                            </div>

                                            {/* Progress bar */}
                                            <div className="w-full h-2 bg-gray-200 rounded-full">
                                                <div
                                                    className="h-2 transition-all bg-green-500 rounded-full"
                                                    style={{ width: `${deck.completion}%` }}
                                                />
                                            </div>

                                            {/* Tags */}
                                            {deck.tags && deck.tags.length > 0 && (
                                                <div className="flex flex-wrap gap-1 pt-2">
                                                    {deck.tags.map((tag) => (
                                                        <Badge key={tag} variant="secondary" className="text-xs">
                                                            {tag}
                                                        </Badge>
                                                    ))}
                                                </div>
                                            )}
                                        </div>
                                    </CardContent>
                                </Card>
                            </Link>
                        ))}
                    </div>
                ) : (
                    <Card>
                        <CardContent className="py-12">
                            <div className="text-center">
                                <RectangleGroupIcon className="w-12 h-12 mx-auto text-gray-400" />
                                <h3 className="mt-2 text-sm font-medium text-gray-900">No decks yet</h3>
                                <p className="mt-1 text-sm text-gray-500">
                                    Get started by creating your first deck.
                                </p>
                                <div className="mt-6">
                                    <Link href={route('decks.create')}>
                                        <Button>
                                            <PlusIcon className="w-5 h-5 mr-2" />
                                            Create Deck
                                        </Button>
                                    </Link>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
