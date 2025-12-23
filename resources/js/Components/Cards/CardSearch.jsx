import { useState, useEffect, useRef } from 'react';
import { Input } from '@/Components/ui/input';
import { MagnifyingGlassIcon } from '@heroicons/react/24/outline';
import CardImage from './CardImage';
import { formatPrice } from '@/lib/utils';

export default function CardSearch({ onCardSelect, placeholder = "Search for cards..." }) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState([]);
    const [loading, setLoading] = useState(false);
    const [showResults, setShowResults] = useState(false);
    const [error, setError] = useState(null);
    const searchRef = useRef(null);
    const debounceTimeout = useRef(null);

    // Close dropdown when clicking outside
    useEffect(() => {
        const handleClickOutside = (event) => {
            if (searchRef.current && !searchRef.current.contains(event.target)) {
                setShowResults(false);
            }
        };

        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    // Debounced search
    useEffect(() => {
        if (query.length < 2) {
            setResults([]);
            setShowResults(false);
            setError(null);
            return;
        }

        if (debounceTimeout.current) {
            clearTimeout(debounceTimeout.current);
        }

        debounceTimeout.current = setTimeout(async () => {
            setLoading(true);
            setError(null);

            try {
                const response = await fetch(`/api/cards/search?q=${encodeURIComponent(query)}&limit=10`);

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                setResults(data.data || []);
                setShowResults(true);
            } catch (error) {
                console.error('Search error:', error);
                setError('Failed to search cards. Please try again.');
                setResults([]);
            } finally {
                setLoading(false);
            }
        }, 300);

        return () => {
            if (debounceTimeout.current) {
                clearTimeout(debounceTimeout.current);
            }
        };
    }, [query]);

    const handleSelect = (card) => {
        onCardSelect(card);
        setQuery('');
        setResults([]);
        setShowResults(false);
        setError(null);
    };

    return (
        <div ref={searchRef} className="relative w-full">
            <div className="relative">
                <MagnifyingGlassIcon className="absolute w-5 h-5 text-gray-400 -translate-y-1/2 left-3 top-1/2" />
                <Input
                    type="text"
                    placeholder={placeholder}
                    value={query}
                    onChange={(e) => setQuery(e.target.value)}
                    onFocus={() => query.length >= 2 && results.length > 0 && setShowResults(true)}
                    className="pl-10"
                />
            </div>

            {/* Results Dropdown */}
            {showResults && (
                <div className="absolute z-50 w-full mt-2 overflow-y-auto bg-white border rounded-lg shadow-lg max-h-96">
                    {loading && (
                        <div className="p-4 text-center text-gray-500">
                            <div className="inline-block w-6 h-6 border-2 border-gray-300 rounded-full border-t-primary animate-spin"></div>
                            <p className="mt-2 text-sm">Searching...</p>
                        </div>
                    )}

                    {error && (
                        <div className="p-4 text-center">
                            <p className="text-sm text-red-600">{error}</p>
                        </div>
                    )}

                    {!loading && !error && results.length === 0 && query.length >= 2 && (
                        <div className="p-4 text-center">
                            <p className="text-sm text-gray-500">No cards found</p>
                        </div>
                    )}

                    {!loading && !error && results.length > 0 && (
                        <div className="divide-y">
                            {results.map((card) => (
                                <div
                                    key={card.id}
                                    onClick={() => handleSelect(card)}
                                    className="flex items-center gap-3 p-3 transition-colors cursor-pointer hover:bg-gray-50"
                                >
                                    <CardImage
                                        card={card}
                                        className="flex-shrink-0 w-16 h-auto rounded"
                                    />
                                    <div className="flex-1 min-w-0">
                                        <h4 className="font-semibold text-gray-900 truncate">
                                            {card.name}
                                        </h4>
                                        <p className="text-sm text-gray-500 truncate">
                                            {card.type_line}
                                        </p>
                                        <div className="flex items-center gap-2 mt-1">
                                            {card.set_name && (
                                                <span className="text-xs text-gray-400">
                                                    {card.set_name}
                                                </span>
                                            )}
                                            {card.price_usd && (
                                                <span className="text-xs font-medium text-green-600">
                                                    {formatPrice(card.price_usd)}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                    <div className="font-mono text-sm text-gray-400">
                                        {card.mana_cost || '—'}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}
