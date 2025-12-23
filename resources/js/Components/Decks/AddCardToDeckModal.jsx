import { useState } from 'react';
import { router } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Button } from '@/Components/ui/button';
import CardImage from '../Cards/CardImage';
import { XMarkIcon } from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';
import axios from 'axios';

export default function AddCardToDeckModal({ deck, card, onClose }) {
    const [formData, setFormData] = useState({
        quantity: 1,
        category: 'mainboard',
        notes: '',
    });
    const [processing, setProcessing] = useState(false);

    const categories = [
        { value: 'mainboard', label: 'Mainboard' },
        { value: 'sideboard', label: 'Sideboard' },
        { value: 'commander', label: 'Commander' },
        { value: 'maybeboard', label: 'Maybeboard' },
    ];

    const handleSubmit = async (e) => {
        e.preventDefault();
        setProcessing(true);

        try {
            await axios.post(`/api/decks/${deck.id}/cards`, {
                card_id: card.id,
                ...formData,
            });

            router.reload({ only: ['deck'] });
            onClose();
        } catch (error) {
            console.error('Error adding card to deck:', error);
            alert('Failed to add card to deck');
        } finally {
            setProcessing(false);
        }
    };

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div className="w-full max-w-2xl bg-white rounded-lg shadow-xl">
                <Card className="border-0">
                    <CardHeader className="border-b">
                        <div className="flex items-start justify-between">
                            <div>
                                <CardTitle>Add to Deck</CardTitle>
                                <CardDescription>Add {card.name} to {deck.name}</CardDescription>
                            </div>
                            <button onClick={onClose} className="text-gray-400 hover:text-gray-600">
                                <XMarkIcon className="w-6 h-6" />
                            </button>
                        </div>
                    </CardHeader>

                    <CardContent className="p-6">
                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {/* Card Preview */}
                            <div>
                                <CardImage card={card} className="w-full rounded-lg" />
                                <div className="mt-4 space-y-2">
                                    <h3 className="font-semibold text-gray-900">{card.name}</h3>
                                    <p className="text-sm text-gray-600">{card.type_line}</p>
                                    {card.oracle_text && (
                                        <p className="pt-2 text-sm text-gray-700">{card.oracle_text}</p>
                                    )}
                                </div>
                            </div>

                            {/* Form */}
                            <form onSubmit={handleSubmit} className="space-y-4">
                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Quantity *
                                    </label>
                                    <Input
                                        type="number"
                                        min="1"
                                        max="99"
                                        value={formData.quantity}
                                        onChange={(e) => setFormData({ ...formData, quantity: parseInt(e.target.value) })}
                                        required
                                    />
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Category
                                    </label>
                                    <select
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                        value={formData.category}
                                        onChange={(e) => setFormData({ ...formData, category: e.target.value })}
                                    >
                                        {categories.map((cat) => (
                                            <option key={cat.value} value={cat.value}>
                                                {cat.label}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Notes (optional)
                                    </label>
                                    <textarea
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                        rows="4"
                                        maxLength="500"
                                        placeholder="Why this card fits the deck..."
                                        value={formData.notes}
                                        onChange={(e) => setFormData({ ...formData, notes: e.target.value })}
                                    />
                                </div>

                                <div className="flex gap-3 pt-4">
                                    <Button type="submit" disabled={processing} className="flex-1">
                                        {processing ? 'Adding...' : 'Add to Deck'}
                                    </Button>
                                    <Button type="button" variant="outline" onClick={onClose}>
                                        Cancel
                                    </Button>
                                </div>
                            </form>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
