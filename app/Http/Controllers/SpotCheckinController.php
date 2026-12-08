<?php

namespace App\Http\Controllers;

use App\Models\Spot;
use App\Models\SpotCheckin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpotCheckinController extends Controller
{
    public function index(Request $request): View
    {
        $vibe = $request->string('vibe')->toString();

        $query = SpotCheckin::with('spot')->orderByDesc('checked_in_at');

        if ($vibe !== '' && array_key_exists($vibe, SpotCheckin::VIBE_TAGS)) {
            $query->where('vibe_tag', $vibe);
        }

        $checkins = $query->paginate(18)->withQueryString();
        $spots = Spot::orderBy('name')->get();

        $vibeCounts = DB::table('spot_checkins')
            ->selectRaw('vibe_tag, COUNT(*) as total')
            ->groupBy('vibe_tag')
            ->pluck('total', 'vibe_tag');

        return view('checkins.index', [
            'checkins' => $checkins,
            'spots' => $spots,
            'vibeFilter' => $vibe,
            'vibeCounts' => $vibeCounts,
            'totalCheckins' => (int) $vibeCounts->sum(),
        ]);
    }

    public function store(Request $request, Spot $spot): RedirectResponse
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'min:2', 'max:60'],
            'vibe_tag' => ['required', Rule::in(array_keys(SpotCheckin::VIBE_TAGS))],
            'noise_level' => ['required', 'integer', 'min:1', 'max:5'],
            'estimated_db' => ['nullable', 'integer', 'min:30', 'max:100'],
            'wifi_mbps' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'wifi_stability' => ['required', 'integer', 'min:1', 'max:5'],
            'outlet_availability' => ['required', 'integer', 'min:1', 'max:3'],
            'crowd_level' => ['required', 'integer', 'min:1', 'max:5'],
            'checkin_hour' => ['nullable', 'integer', 'min:0', 'max:23'],
            'note' => ['nullable', 'string', 'max:280'],
        ]);

        $now = now();
        $hour = isset($validated['checkin_hour'])
            ? (int) $validated['checkin_hour']
            : (int) $now->format('G');

        $noiseLevel = (int) $validated['noise_level'];
        $estimatedDb = isset($validated['estimated_db'])
            ? (int) $validated['estimated_db']
            : SpotCheckin::defaultDbForNoiseLevel($noiseLevel);

        DB::transaction(function () use ($spot, $validated, $now, $hour, $noiseLevel, $estimatedDb) {
            SpotCheckin::create([
                'spot_id' => $spot->id,
                'reporter_name' => $validated['reporter_name'],
                'vibe_tag' => $validated['vibe_tag'],
                'noise_level' => $noiseLevel,
                'estimated_db' => $estimatedDb,
                'wifi_mbps' => $validated['wifi_mbps'] ?? null,
                'wifi_stability' => (int) $validated['wifi_stability'],
                'outlet_availability' => (int) $validated['outlet_availability'],
                'crowd_level' => (int) $validated['crowd_level'],
                'checkin_hour' => $hour,
                'note' => $validated['note'] ?? null,
                'checked_in_at' => $now,
            ]);

            $spot->recalculateAggregates();
        });

        return redirect()
            ->route('spots.show', $spot)
            ->with('status', "Check-in kondisi di {$spot->name} tercatat dan skor fokus diperbarui.");
    }

    public function storeFromFeed(Request $request): RedirectResponse
    {
        $request->validate([
            'spot_slug' => ['required', 'exists:spots,slug'],
        ]);

        $spot = Spot::where('slug', $request->string('spot_slug')->toString())->firstOrFail();

        return $this->store($request, $spot);
    }
}
