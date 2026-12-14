<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(): View
    {
        return view('card.index');
    }

    public function show(Request $request): View
    {
        $card = $request->validate([
            'to' => ['required', 'string', 'max:255'],
            'from' => ['required', 'string', 'max:255'],
            'wish' => ['required', 'string', 'max:1000'],
        ]);

        return view('card.show', $card);
    }
}
