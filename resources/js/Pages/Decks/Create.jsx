import { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Input } from '@/Components/ui/input';
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge';

export default function DecksCreate({ formats }) {
    const [formData, setFormData] = useState({
        name: '',
        format: '',
        description: '',
        tags: [],
        is_public: false,
    });

    const [tagInput, setTagInput] = useState('');
    const [processing, setProcessing] = useState(false);

    const handleSubmit = (e) => {
        e.preventDefault();
        setProcessing(true);

        router.post(route('decks.store'), formData, {
            onFinish: () => setProcessing(false),
        });
    };

    const addTag = () => {
        if (tagInput && !formData.tags.includes(tagInput)) {
            setFormData({
                ...formData,
                tags: [...formData.tags, tagInput],
            });
            setTagInput('');
        }
    };

    const removeTag = (tag) => {
        setFormData({
            ...formData,
            tags: formData.tags.filter((t) => t !== tag),
        });
    };

    return (
        <AuthenticatedLayout>
            <Head title="Create Deck" />

            <div className="max-w-2xl mx-auto space-y-6">
                <div>
                    <h1 className="text-3xl font-bold text-gray-900">Create New Deck</h1>
                    <p className="mt-2 text-gray-600">Build a new deck from scratch</p>
                </div>

                <form onSubmit={handleSubmit}>
                    <Card>
                        <CardHeader>
                            <CardTitle>Deck Details</CardTitle>
                            <CardDescription>Basic information about your deck</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            {/* Deck Name */}
                            <div>
                                <label className="block mb-2 text-sm font-medium text-gray-700">
                                    Deck Name *
                                </label>
                                <Input
                                    type="text"
                                    placeholder="My Awesome Deck"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    required
                                />
                            </div>

                            {/* Format */}
                            <div>
                                <label className="block mb-2 text-sm font-medium text-gray-700">
                                    Format
                                </label>
                                <select
                                    className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                    value={formData.format}
                                    onChange={(e) => setFormData({ ...formData, format: e.target.value })}
                                >
                                    <option value="">Select a format</option>
                                    {formats.map((format) => (
                                        <option key={format} value={format}>
                                            {format.charAt(0).toUpperCase() + format.slice(1)}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Description */}
                            <div>
                                <label className="block mb-2 text-sm font-medium text-gray-700">
                                    Description
                                </label>
                                <textarea
                                    className="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary"
                                    rows="4"
                                    placeholder="Describe your deck strategy..."
                                    value={formData.description}
                                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                />
                            </div>

                            {/* Tags */}
                            <div>
                                <label className="block mb-2 text-sm font-medium text-gray-700">
                                    Tags
                                </label>
                                <div className="flex gap-2">
                                    <Input
                                        type="text"
                                        placeholder="Add a tag..."
                                        value={tagInput}
                                        onChange={(e) => setTagInput(e.target.value)}
                                        onKeyPress={(e) => {
                                            if (e.key === 'Enter') {
                                                e.preventDefault();
                                                addTag();
                                            }
                                        }}
                                    />
                                    <Button type="button" onClick={addTag} variant="outline">
                                        Add
                                    </Button>
                                </div>
                                {formData.tags.length > 0 && (
                                    <div className="flex flex-wrap gap-2 mt-3">
                                        {formData.tags.map((tag) => (
                                            <Badge
                                                key={tag}
                                                variant="secondary"
                                                className="cursor-pointer"
                                                onClick={() => removeTag(tag)}
                                            >
                                                {tag} ×
                                            </Badge>
                                        ))}
                                    </div>
                                )}
                            </div>

                            {/* Public/Private */}
                            <div className="flex items-center">
                                <input
                                    type="checkbox"
                                    id="is_public"
                                    className="w-4 h-4 border-gray-300 rounded text-primary focus:ring-primary"
                                    checked={formData.is_public}
                                    onChange={(e) => setFormData({ ...formData, is_public: e.target.checked })}
                                />
                                <label htmlFor="is_public" className="ml-2 text-sm text-gray-700">
                                    Make this deck public
                                </label>
                            </div>

                            {/* Submit */}
                            <div className="flex gap-3 pt-4">
                                <Button type="submit" disabled={processing}>
                                    {processing ? 'Creating...' : 'Create Deck'}
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => router.visit(route('decks.index'))}
                                >
                                    Cancel
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
