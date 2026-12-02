<?php

namespace App\Http\Controllers;

use App\Http\Resources\EntryResource;
use App\Http\Resources\GroupResource;
use Illuminate\Http\Request;
use Inertia\Response;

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
