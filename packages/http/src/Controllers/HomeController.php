<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response;
use Larch\Http\Resources\EntryResource;
use Larch\Http\Resources\GroupResource;

class HomeController extends Controller
{
    /**
     * Show the home dashboard.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return inertia('Home', [
            'entries' => $user
                ? EntryResource::collection($user->entries()->latest()->get())
                : [],
            'groups' => $user
                ? GroupResource::collection($user->groups()->with('entries')->latest()->get())
                : [],
        ]);
    }
}
