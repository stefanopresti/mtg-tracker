import { clsx } from "clsx"
import { twMerge } from "tailwind-merge"

export function cn(...inputs) {
    return twMerge(clsx(inputs))
}

export function formatPrice(price) {
    if (!price) return 'N/A'
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(price)
}

export function formatDate(date) {
    if (!date) return 'N/A'
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    }).format(new Date(date))
}

export function getManaSymbol(color) {
    const colors = {
        W: '⚪',
        U: '🔵',
        B: '⚫',
        R: '🔴',
        G: '🟢',
        C: '◇',
    }
    return colors[color] || color
}
