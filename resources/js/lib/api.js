import axios from 'axios';

// Configure axios defaults
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.withCredentials = true;

/**
 * Card API
 */
export const cardApi = {
    search: (query, limit = 20) =>
        axios.get('/api/cards/search', { params: { q: query, limit } }),

    get: (scryfallId) =>
        axios.get(`/api/cards/${scryfallId}`),

    getPrintings: (scryfallId) =>
        axios.get(`/api/cards/${scryfallId}/printings`),
};

/**
 * Collection API
 */
export const collectionApi = {
    addCard: (data) =>
        axios.post('/api/collection/cards', data),

    updateCard: (userCardId, data) =>
        axios.patch(`/api/collection/cards/${userCardId}`, data),

    removeCard: (userCardId) =>
        axios.delete(`/api/collection/cards/${userCardId}`),
};

/**
 * Deck API
 */
export const deckApi = {
    create: (data) =>
        axios.post('/api/decks', data),

    addCard: (deckId, data) =>
        axios.post(`/api/decks/${deckId}/cards`, data),

    updateCard: (deckId, deckCardId, data) =>
        axios.patch(`/api/decks/${deckId}/cards/${deckCardId}`, data),

    removeCard: (deckId, deckCardId) =>
        axios.delete(`/api/decks/${deckId}/cards/${deckCardId}`),

    import: (deckId, deckList, category = 'mainboard') =>
        axios.post(`/api/decks/${deckId}/import`, { deck_list: deckList, category }),

    export: (deckId) =>
        axios.get(`/api/decks/${deckId}/export`),
};

/**
 * Wishlist API
 */
export const wishlistApi = {
    addItem: (data) =>
        axios.post('/api/wishlist/items', data),

    removeItem: (itemId) =>
        axios.delete(`/api/wishlist/items/${itemId}`),
};
