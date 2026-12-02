<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $leaderboards = Score::orderByDesc('points')
            ->orderBy('time_seconds', 'asc')
            ->orderBy('moves', 'asc')
            ->take(10)
            ->get();

        $playerName = $request->session()->get('player_name');

        return view('game', compact('leaderboards', 'playerName'));
    }

    public function setPlayer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'player_name' => 'required|string|max:30',
        ]);

        $name = trim($validated['player_name']);
        $request->session()->put('player_name', $name);

        return response()->json([
            'status' => 'ok',
            'player_name' => $name,
        ]);
    }

    public function storeScore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'player_name' => 'nullable|string|max:30',
            'level' => 'required|integer|in:1,2',
            'moves' => 'required|integer|min:1',
            'time_seconds' => 'required|integer|min:1',
        ]);

        $playerName = $validated['player_name']
            ?? $request->session()->get('player_name')
            ?? 'Pemain';

        $baseScore = $validated['level'] === 1 ? 1000 : 2000;
        $penalty = ($validated['moves'] * 10) + ($validated['time_seconds'] * 5);
        $finalPoints = max(100, $baseScore - $penalty);

        $score = Score::create([
            'player_name' => $playerName,
            'level' => $validated['level'],
            'moves' => $validated['moves'],
            'time_seconds' => $validated['time_seconds'],
            'points' => $finalPoints,
        ]);

        return response()->json([
            'status' => 'success',
            'points' => $finalPoints,
            'score' => $score,
        ]);
    }
}