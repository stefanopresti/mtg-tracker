<?php

namespace App\Http\Controllers;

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
}
