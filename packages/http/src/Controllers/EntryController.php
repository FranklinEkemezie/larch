<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Larch\Core\Models\Entry;
use Larch\Http\Requests\StoreEntryRequest;
use Larch\Http\Requests\UpdateEntryRequest;
use Larch\Http\Resources\EntryResource;
use Larch\Http\Resources\GroupResource;

class EntryController extends Controller
{
    /**
     * List the signed in user's entries.
     */
    public function index(Request $request): Response
    {
        $entries = $request->user()->entries()->latest()->get();

        return inertia('entry/index', [
            'entries' => EntryResource::collection($entries),
        ]);
    }

    /**
     * Show the form for creating a new entry.
     */
    public function create(Request $request): Response
    {
        return inertia('entry/create', [
            'groups' => GroupResource::collection(
                $request->user()->groups()->latest()->get(),
            ),
        ]);
    }

    /**
     * Store a new entry for the signed in user.
     */
    public function store(StoreEntryRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $entry = $request->user()->entries()->create(
                $request->safe()->only(['title', 'unit', 'completed', 'total']),
            );

            $groupUuids = $request->validated('groups', []);

            if ($groupUuids !== []) {
                $entry->groups()->attach(
                    $request->user()->groups()->whereIn('uuid', $groupUuids)->pluck('id'),
                );
            }
        });

        return redirect()->route('entries.index');
    }

    /**
     * Show an entry with the groups it belongs to.
     */
    public function show(Request $request, Entry $entry): Response
    {
        abort_unless($request->user()->is($entry->user), 404);

        $entry->load('groups');

        return inertia('entry/show', [
            'entry' => EntryResource::make($entry),
            'groups' => GroupResource::collection($entry->groups),
        ]);
    }

    /**
     * Show the form for editing an entry.
     */
    public function edit(Request $request, Entry $entry): Response
    {
        abort_unless($request->user()->is($entry->user), 404);

        return inertia('entry/edit', [
            'entry' => EntryResource::make($entry),
        ]);
    }

    /**
     * Update an entry.
     */
    public function update(UpdateEntryRequest $request, Entry $entry): RedirectResponse
    {
        $this->authorize('update', $entry);

        $entry->update($request->validated());

        return redirect()->route('entries.index');
    }

    /**
     * Delete an entry.
     */
    public function destroy(Entry $entry): RedirectResponse
    {
        $this->authorize('delete', $entry);

        $entry->delete();

        return redirect()->route('entries.index');
    }
}
