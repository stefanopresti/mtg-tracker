<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Services\DeckService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class DeckController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(
        private DeckService $deckService
    ) {}

    /**
     * Display list of user's decks
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $decks = $this->deckService->getUserDecks($user);

        return Inertia::render('Decks/Index', [
            'decks' => $decks,
        ]);
    }

    /**
     * Show the form for creating a new deck
     */
    public function create(): Response
    {
        return Inertia::render('Decks/Create', [
            'formats' => Deck::FORMATS,
        ]);
    }

    /**
     * Store a newly created deck
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => 'nullable|in:' . implode(',', Deck::FORMATS),
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_public' => 'boolean',
        ]);

        $deck = $this->deckService->createDeck($request->user(), $validated);

        return redirect()
            ->route('decks.show', $deck)
            ->with('success', 'Deck created successfully!');
    }

    /**
     * Display a specific deck
     */
    public function show(Deck $deck): Response
    {
        $this->authorize('view', $deck);

        $deckDetails = $this->deckService->getDeckDetails($deck);

        return Inertia::render('Decks/Show', [
            'deck' => $deckDetails,
            'formats' => Deck::FORMATS,
        ]);
    }

    /**
     * Show the form for editing a deck
     */
    public function edit(Deck $deck): Response
    {
        $this->authorize('update', $deck);

        $deckDetails = $this->deckService->getDeckDetails($deck);

        return Inertia::render('Decks/Edit', [
            'deck' => $deckDetails,
            'formats' => Deck::FORMATS,
        ]);
    }

    /**
     * Update the specified deck
     */
    public function update(Request $request, Deck $deck): RedirectResponse
    {
        $this->authorize('update', $deck);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => 'nullable|in:' . implode(',', Deck::FORMATS),
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_public' => 'boolean',
        ]);

        $this->deckService->updateDeck($deck, $validated);

        return redirect()
            ->route('decks.show', $deck)
            ->with('success', 'Deck updated successfully!');
    }

    /**
     * Remove the specified deck
     */
    public function destroy(Deck $deck): RedirectResponse
    {
        $this->authorize('delete', $deck);

        $this->deckService->deleteDeck($deck);

        return redirect()
            ->route('decks.index')
            ->with('success', 'Deck deleted successfully!');
    }
}
