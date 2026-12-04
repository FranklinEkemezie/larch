<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Larch\Core\Models\Group;
use Larch\Http\Requests\CreateGroupRequest;
use Larch\Http\Requests\UpdateGroupRequest;
use Larch\Http\Resources\EntryResource;
use Larch\Http\Resources\GroupResource;

class GroupController extends Controller
{
    /**
     * List the signed in user's groups.
     */
    public function index(Request $request): Response
    {
        $groups = $request->user()->groups()
            ->with('entries')
            ->latest()
            ->get();

        return inertia('group/index', [
            'groups' => GroupResource::collection($groups),
        ]);
    }

    /**
     * Show the form for creating a new group.
     */
    public function create(Request $request): Response
    {
        return inertia('group/create', [
            'entries' => EntryResource::collection(
                $request->user()->entries()->latest('updated_at')->get(),
            ),
        ]);
    }

    /**
     * Store a new group for the signed in user.
     */
    public function store(CreateGroupRequest $request): RedirectResponse
    {
        $group = DB::transaction(function () use ($request) {
            $group = $request->user()->groups()->create(
                $request->safe()->only('name'),
            );

            $group->entries()->attach(
                $this->entryIds($request),
            );

            return $group;
        });

        return redirect()->route('groups.show', $group);
    }

    /**
     * Show a group with its entries.
     */
    public function show(Request $request, Group $group): Response
    {
        abort_unless($request->user()->is($group->user), 404);

        $group->load('entries');

        return inertia('group/show', [
            'group' => GroupResource::make($group),
        ]);
    }

    /**
     * Show the form for editing a group.
     */
    public function edit(Request $request, Group $group): Response
    {
        abort_unless($request->user()->is($group->user), 404);

        return inertia('group/edit', [
            'group' => GroupResource::make($group),
            'entries' => EntryResource::collection(
                $request->user()->entries()->latest('updated_at')->get(),
            ),
        ]);
    }

    /**
     * Update a group and its entries.
     */
    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        $this->authorize('update', $group);

        DB::transaction(function () use ($request, $group) {
            $group->update($request->safe()->only('name'));

            $group->entries()->sync(
                $this->entryIds($request),
            );
        });

        return redirect()->route('groups.show', $group);
    }

    /**
     * Delete a group. Its entries are kept.
     */
    public function destroy(Group $group): RedirectResponse
    {
        $this->authorize('delete', $group);

        $group->delete();

        return redirect()->route('groups.index');
    }

    /**
     * Resolve the validated entry UUIDs to the signed in user's entry IDs.
     *
     * @return array<int, int>
     */
    private function entryIds(UpdateGroupRequest|CreateGroupRequest $request): array
    {
        $uuids = $request->validated('entries', []);

        if ($uuids === []) {
            return [];
        }

        return $request->user()
            ->entries()
            ->whereIn('uuid', $uuids)
            ->pluck('id')
            ->all();
    }
}
