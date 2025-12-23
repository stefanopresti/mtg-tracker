import CardImage from './CardImage';
import { Badge } from '@/Components/ui/badge';
import { formatPrice } from '@/lib/utils';

export default function CardGrid({ cards, onCardClick }) {
    if (!cards || cards.length === 0) {
        return (
            <div className="py-12 text-center">
                <p className="text-gray-500">No cards found</p>
            </div>
        );
    }

    return (
        <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            {cards.map((item) => {
                const card = item.card || item;

                return (
                    <div
                        key={item.id}
                        className="relative cursor-pointer group"
                        onClick={() => onCardClick?.(card)}
                    >
                        <div className="relative aspect-[5/7] overflow-hidden rounded-lg">
                            <CardImage
                                card={card}
                                className="object-cover w-full h-full transition-transform group-hover:scale-105"
                            />

                            {/* Hover overlay */}
                            <div className="absolute inset-0 transition-opacity opacity-0 bg-gradient-to-t from-black/60 to-transparent group-hover:opacity-100">
                                <div className="absolute bottom-0 left-0 right-0 p-3">
                                    <p className="text-sm font-semibold text-white line-clamp-2">
                                        {card.name}
                                    </p>
                                    {card.price_usd && (
                                        <p className="mt-1 text-xs text-green-400">
                                            {formatPrice(card.price_usd)}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Quantity badge */}
                        {item.quantity > 1 && (
                            <Badge className="absolute top-2 right-2" variant="secondary">
                                x{item.quantity}
                            </Badge>
                        )}

                        {/* Foil indicator */}
                        {item.foil && (
                            <div className="absolute top-2 left-2">
                                <Badge variant="default">✨ Foil</Badge>
                            </div>
                        )}
                    </div>
                );
            })}
        </div>
    );
}
