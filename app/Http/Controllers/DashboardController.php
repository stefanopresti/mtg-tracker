<?php

namespace App\Http\Controllers;

use App\Services\CollectionService;
use App\Services\DeckService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private CollectionService $collectionService,
        private DeckService $deckService
    ) {}

    /**
     * Display the dashboard with overview stats
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Get collection stats
        $collectionStats = $this->collectionService->getStats($user);

        // Get recent decks
        $recentDecks = $this->deckService->getUserDecks($user)
            ->take(5);

        return Inertia::render('Dashboard', [
            'stats' => [
                'collection' => $collectionStats,
                'total_decks' => $user->decks()->count(),
                'wishlist_items' => $user->wishlists()
                    ->with('items')
                    ->get()
                    ->sum(fn($w) => $w->items->count()),
            ],
            'recent_decks' => $recentDecks,
        ]);
    }
}
