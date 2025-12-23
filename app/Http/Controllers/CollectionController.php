<?php

namespace App\Http\Controllers;

use App\Models\UserCard;
use App\Services\CollectionService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CollectionController extends Controller
{
    public function __construct(
        private CollectionService $collectionService
    ) {}

    /**
     * Display user's collection
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Get filters from query string
        $filters = [
            'search' => $request->query('search'),
            'colors' => $request->query('colors', []),
            'rarity' => $request->query('rarity'),
            'foil' => $request->query('foil'),
        ];

        // Get collection with filters
        $collection = $this->collectionService->getUserCollection($user, $filters);

        // Get stats
        $stats = $this->collectionService->getStats($user);

        return Inertia::render('Collection/Index', [
            'collection' => $collection,
            'stats' => $stats,
            'filters' => $filters,
        ]);
    }

    /**
     * Store a new card in collection
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'quantity' => 'nullable|integer|min:1|max:999',
            'condition' => 'nullable|in:' . implode(',', UserCard::CONDITIONS),
            'foil' => 'boolean',
            'language' => 'nullable|string|max:10',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->collectionService->addCard(
            $request->user(),
            $validated['card_id'],
            $validated
        );

        return redirect()
            ->route('collection.index')
            ->with('success', 'Card added to collection!');
    }
}
