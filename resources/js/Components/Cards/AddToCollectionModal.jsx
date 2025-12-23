import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge';
import CardImage from './CardImage';
import { XMarkIcon } from '@heroicons/react/24/outline';
import { formatPrice } from '@/lib/utils';

export default function AddToCollectionModal({ card, onClose }) {
    const { data, setData, post, processing, errors } = useForm({
        card_id: card.id,
        quantity: 1,
        condition: 'near_mint',
        foil: false,
        language: 'en',
        purchase_price: '',
        purchase_date: '',
        notes: '',
    });

    const conditions = [
        { value: 'near_mint', label: 'Near Mint' },
        { value: 'lightly_played', label: 'Lightly Played' },
        { value: 'moderately_played', label: 'Moderately Played' },
        { value: 'heavily_played', label: 'Heavily Played' },
        { value: 'damaged', label: 'Damaged' },
    ];

    const handleSubmit = (e) => {
        e.preventDefault();

        post(route('collection.store'), {  // ← Use named route
            onSuccess: () => {
                onClose();
            },
        });
    };

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" onClick={onClose}>
            <div
                className="w-full max-w-2xl max-h-[90vh] overflow-y-auto bg-white rounded-lg shadow-xl"
                onClick={(e) => e.stopPropagation()}
            >
                <Card className="border-0">
                    <CardHeader className="border-b">
                        <div className="flex items-start justify-between">
                            <div>
                                <CardTitle>Add to Collection</CardTitle>
                                <CardDescription>Add {card.name} to your collection</CardDescription>
                            </div>
                            <button
                                onClick={onClose}
                                className="text-gray-400 hover:text-gray-600"
                                type="button"
                            >
                                <XMarkIcon className="w-6 h-6" />
                            </button>
                        </div>
                    </CardHeader>

                    <CardContent className="p-6">
                        {Object.keys(errors).length > 0 && (
                            <div className="p-3 mb-4 border border-red-200 rounded-lg bg-red-50">
                                {Object.values(errors).map((error, idx) => (
                                    <p key={idx} className="text-sm text-red-600">{error}</p>
                                ))}
                            </div>
                        )}

                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {/* Card Preview */}
                            <div>
                                <CardImage card={card} className="w-full rounded-lg" />

                                <div className="mt-4 space-y-2">
                                    <h3 className="font-semibold text-gray-900">{card.name}</h3>
                                    <p className="text-sm text-gray-600">{card.type_line}</p>

                                    {card.set_name && (
                                        <Badge variant="outline">{card.set_name}</Badge>
                                    )}

                                    {card.price_usd && (
                                        <div className="pt-2">
                                            <p className="text-sm text-gray-600">Market Price</p>
                                            <p className="text-lg font-semibold text-green-600">
                                                {formatPrice(card.price_usd)}
                                            </p>
                                        </div>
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
                                        max="999"
                                        value={data.quantity}
                                        onChange={(e) => setData('quantity', parseInt(e.target.value) || 1)}
                                        required
                                    />
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Condition
                                    </label>
                                    <select
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                        value={data.condition}
                                        onChange={(e) => setData('condition', e.target.value)}
                                    >
                                        {conditions.map((condition) => (
                                            <option key={condition.value} value={condition.value}>
                                                {condition.label}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="foil"
                                        className="w-4 h-4 border-gray-300 rounded text-primary focus:ring-primary"
                                        checked={data.foil}
                                        onChange={(e) => setData('foil', e.target.checked)}
                                    />
                                    <label htmlFor="foil" className="ml-2 text-sm text-gray-700">
                                        Foil
                                    </label>
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Language
                                    </label>
                                    <Input
                                        type="text"
                                        maxLength="10"
                                        value={data.language}
                                        onChange={(e) => setData('language', e.target.value)}
                                    />
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Purchase Price (optional)
                                    </label>
                                    <Input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="0.00"
                                        value={data.purchase_price}
                                        onChange={(e) => setData('purchase_price', e.target.value)}
                                    />
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Purchase Date (optional)
                                    </label>
                                    <Input
                                        type="date"
                                        value={data.purchase_date}
                                        onChange={(e) => setData('purchase_date', e.target.value)}
                                    />
                                </div>

                                <div>
                                    <label className="block mb-2 text-sm font-medium text-gray-700">
                                        Notes (optional)
                                    </label>
                                    <textarea
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                        rows="3"
                                        maxLength="1000"
                                        placeholder="Any additional notes..."
                                        value={data.notes}
                                        onChange={(e) => setData('notes', e.target.value)}
                                    />
                                </div>

                                <div className="flex gap-3 pt-4">
                                    <Button type="submit" disabled={processing} className="flex-1">
                                        {processing ? 'Adding...' : 'Add to Collection'}
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={onClose}
                                        disabled={processing}
                                    >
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
