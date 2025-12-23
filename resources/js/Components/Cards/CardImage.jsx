import { useState } from 'react';

export default function CardImage({ card, size = 'normal', className = '' }) {
    const [imageError, setImageError] = useState(false);

    const imageUrl = card.image_url || card.image_uris?.[size] || card.image_uris?.normal;

    if (imageError || !imageUrl) {
        return (
            <div className={`bg-gray-200 rounded-lg flex items-center justify-center ${className}`}>
                <div className="p-4 text-center">
                    <p className="text-sm font-medium text-gray-500">{card.name}</p>
                    <p className="mt-1 text-xs text-gray-400">Image not available</p>
                </div>
            </div>
        );
    }

    return (
        <img
            src={imageUrl}
            alt={card.name}
            className={`rounded-lg ${className}`}
            onError={() => setImageError(true)}
            loading="lazy"
        />
    );
}
