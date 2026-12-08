<?php

namespace App\Http\Controllers;

use App\Models\Spot;
use App\Models\SpotCheckin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpotController extends Controller
{
    public function overview(): View
    {
        $spots = Spot::orderByDesc('focus_score')->get();

        $totalSpots = $spots->count();
        $openNowCount = $spots->filter(fn (Spot $s) => $s->isOpenNow())->count();
        $spotsWithData = $spots->where('checkins_count', '>', 0);

        $globalAvgDb = $spotsWithData->isNotEmpty()
            ? round($spotsWithData->avg('avg_noise_db'), 1)
            : 0.0;

        $globalAvgMbps = $spotsWithData->isNotEmpty()
            ? round($spotsWithData->avg('avg_wifi_mbps'), 1)
            : 0.0;

        $globalAvgStability = $spotsWithData->isNotEmpty()
            ? round($spotsWithData->avg('avg_wifi_stability'), 2)
            : 0.0;

        $totalCheckins = (int) SpotCheckin::count();

        // Hourly acoustic & crowd average across all spots (07:00 - 23:00)
        $hourlyRaw = DB::table('spot_checkins')
            ->selectRaw('checkin_hour, AVG(estimated_db) as avg_db, AVG(crowd_level) as avg_crowd, COUNT(*) as reports')
            ->whereBetween('checkin_hour', [7, 23])
            ->groupBy('checkin_hour')
            ->get()
            ->keyBy('checkin_hour');

        $hourlyOverview = [];
        for ($h = 7; $h <= 23; $h++) {
            $row = $hourlyRaw->get($h);
            $hourlyOverview[] = [
                'hour' => $h,
                'label' => sprintf('%02d:00', $h),
                'avg_db' => $row ? round((float) $row->avg_db, 1) : null,
                'avg_crowd' => $row ? round((float) $row->avg_crowd, 2) : null,
                'reports' => $row ? (int) $row->reports : 0,
            ];
        }

        // Identify quietest hour & peak noisy hour from real data
        $hoursWithReports = collect($hourlyOverview)->filter(fn ($r) => $r['reports'] > 0);
        $quietestHour = $hoursWithReports->sortBy('avg_db')->first();
        $noisiestHour = $hoursWithReports->sortByDesc('avg_db')->first();

        $recentCheckins = SpotCheckin::with('spot')
            ->orderByDesc('checked_in_at')
            ->limit(6)
            ->get();

        $topSpots = $spots->take(6);

        return view('spots.overview', [
            'totalSpots' => $totalSpots,
            'openNowCount' => $openNowCount,
            'globalAvgDb' => $globalAvgDb,
            'globalAvgMbps' => $globalAvgMbps,
            'globalAvgStability' => $globalAvgStability,
            'totalCheckins' => $totalCheckins,
            'hourlyOverview' => $hourlyOverview,
            'quietestHour' => $quietestHour,
            'noisiestHour' => $noisiestHour,
            'recentCheckins' => $recentCheckins,
            'topSpots' => $topSpots,
            'allSpotsForModal' => $spots->sortBy('name')->values(),
        ]);
    }

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $district = $request->string('district')->toString();
        $noise = $request->string('noise')->toString();
        $outlets = $request->string('outlets')->toString();
        $wifi = $request->string('wifi')->toString();
        $hours = $request->string('hours')->toString();
        $search = trim($request->string('q')->toString());
        $sort = $request->string('sort')->toString() ?: 'focus';

        // Category counts across entire dataset (honest zeros)
        $rawCategoryCounts = DB::table('spots')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryCounts = [
            'all' => (int) $rawCategoryCounts->sum(),
        ];
        foreach (array_keys(Spot::CATEGORIES) as $catKey) {
            $categoryCounts[$catKey] = (int) ($rawCategoryCounts[$catKey] ?? 0);
        }

        $query = Spot::query();

        if ($category !== '' && array_key_exists($category, Spot::CATEGORIES)) {
            $query->where('category', $category);
        }

        if ($district !== '') {
            $query->where('district', $district);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($noise === 'quiet') {
            $query->where('checkins_count', '>', 0)->where('avg_noise_db', '<=', 50);
        } elseif ($noise === 'moderate') {
            $query->where('checkins_count', '>', 0)->where('avg_noise_db', '<=', 62);
        }

        if ($outlets === 'every_seat') {
            $query->where('power_outlets', 'every_seat');
        } elseif ($outlets === 'ample_plus') {
            $query->whereIn('power_outlets', ['every_seat', 'ample']);
        }

        if ($wifi === 'stable') {
            $query->where('avg_wifi_stability', '>=', 4.0);
        } elseif ($wifi === 'fast') {
            $query->where('avg_wifi_mbps', '>=', 50);
        }

        if ($hours === 'late_night') {
            $query->where(function ($q) {
                $q->where('is_24_hours', true)
                    ->orWhere('close_time', '>=', '22:00:00')
                    ->orWhere('close_time', '<=', '04:00:00');
            });
        }

        match ($sort) {
            'quietest' => $query->orderByRaw('CASE WHEN checkins_count = 0 THEN 1 ELSE 0 END, avg_noise_db ASC'),
            'fastest_wifi' => $query->orderByDesc('avg_wifi_mbps'),
            'latest' => $query->orderByDesc('last_checkin_at'),
            default => $query->orderByDesc('focus_score')->orderByDesc('checkins_count'),
        };

        $spots = $query->get();

        if ($hours === 'open_now') {
            $spots = $spots->filter(fn (Spot $spot) => $spot->isOpenNow())->values();
        }

        $districts = Spot::query()
            ->select('district')
            ->distinct()
            ->orderBy('district')
            ->pluck('district');

        return view('spots.index', [
            'spots' => $spots,
            'categoryCounts' => $categoryCounts,
            'districts' => $districts,
            'filters' => [
                'category' => $category,
                'district' => $district,
                'noise' => $noise,
                'outlets' => $outlets,
                'wifi' => $wifi,
                'hours' => $hours,
                'q' => $search,
                'sort' => $sort,
            ],
        ]);
    }

    public function create(): View
    {
        return view('spots.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'category' => ['required', Rule::in(array_keys(Spot::CATEGORIES))],
            'district' => ['required', 'string', 'min:2', 'max:80'],
            'address' => ['required', 'string', 'min:5', 'max:200'],
            'is_24_hours' => ['nullable', 'boolean'],
            'open_time' => ['required_unless:is_24_hours,1', 'nullable', 'date_format:H:i'],
            'close_time' => ['required_unless:is_24_hours,1', 'nullable', 'date_format:H:i'],
            'power_outlets' => ['required', Rule::in(array_keys(Spot::POWER_OUTLETS))],
            'seating_capacity' => ['required', 'integer', 'min:4', 'max:1000'],
            'ac_temp' => ['required', Rule::in(array_keys(Spot::AC_TEMPS))],
            'coffee_price_min' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'description' => ['nullable', 'string', 'max:1000'],
            // Optional initial check-in
            'include_checkin' => ['nullable', 'boolean'],
            'reporter_name' => ['required_if:include_checkin,1', 'nullable', 'string', 'max:60'],
            'vibe_tag' => ['required_if:include_checkin,1', 'nullable', Rule::in(array_keys(SpotCheckin::VIBE_TAGS))],
            'noise_level' => ['required_if:include_checkin,1', 'nullable', 'integer', 'min:1', 'max:5'],
            'estimated_db' => ['nullable', 'integer', 'min:30', 'max:100'],
            'wifi_mbps' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'wifi_stability' => ['required_if:include_checkin,1', 'nullable', 'integer', 'min:1', 'max:5'],
            'outlet_availability' => ['required_if:include_checkin,1', 'nullable', 'integer', 'min:1', 'max:3'],
            'crowd_level' => ['required_if:include_checkin,1', 'nullable', 'integer', 'min:1', 'max:5'],
            'note' => ['nullable', 'string', 'max:280'],
        ]);

        $is24h = (bool) ($validated['is_24_hours'] ?? false);

        $spot = DB::transaction(function () use ($validated, $is24h) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $suffix = 2;
            while (Spot::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$suffix}";
                $suffix++;
            }

            $spot = Spot::create([
                'name' => $validated['name'],
                'slug' => $slug,
                'category' => $validated['category'],
                'district' => $validated['district'],
                'address' => $validated['address'],
                'open_time' => $is24h ? '00:00:00' : ($validated['open_time'] . ':00'),
                'close_time' => $is24h ? '23:59:00' : ($validated['close_time'] . ':00'),
                'is_24_hours' => $is24h,
                'power_outlets' => $validated['power_outlets'],
                'seating_capacity' => $validated['seating_capacity'],
                'ac_temp' => $validated['ac_temp'],
                'coffee_price_min' => (int) ($validated['coffee_price_min'] ?? 0),
                'description' => $validated['description'] ?? null,
            ]);

            if (! empty($validated['include_checkin'])) {
                $now = now();
                $noiseLevel = (int) $validated['noise_level'];
                $estimatedDb = isset($validated['estimated_db'])
                    ? (int) $validated['estimated_db']
                    : SpotCheckin::defaultDbForNoiseLevel($noiseLevel);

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
                    'checkin_hour' => (int) $now->format('G'),
                    'note' => $validated['note'] ?? null,
                    'checked_in_at' => $now,
                ]);

                $spot->recalculateAggregates();
            }

            return $spot;
        });

        return redirect()
            ->route('spots.show', $spot)
            ->with('status', "Spot \"{$spot->name}\" berhasil ditambahkan ke direktori LokaNugas.");
    }

    public function show(Spot $spot): View
    {
        $checkins = $spot->latestCheckins()->limit(20)->get();
        $hourlyProfile = $spot->hourlyProfile();

        $hoursWithData = collect($hourlyProfile)->filter(fn ($h) => $h['count'] > 0);
        $bestHour = $hoursWithData->sortBy('avg_db')->first();
        $peakHour = $hoursWithData->sortByDesc('avg_crowd')->first();

        // Vibe distribution computed from real check-ins
        $vibeCountsRaw = $spot->checkins()
            ->selectRaw('vibe_tag, COUNT(*) as total')
            ->groupBy('vibe_tag')
            ->pluck('total', 'vibe_tag');

        $vibeDistribution = [];
        foreach (SpotCheckin::VIBE_TAGS as $key => $label) {
            $count = (int) ($vibeCountsRaw[$key] ?? 0);
            if ($count > 0) {
                $vibeDistribution[] = [
                    'key' => $key,
                    'label' => $label,
                    'count' => $count,
                    'pct' => $spot->checkins_count > 0 ? round(($count / $spot->checkins_count) * 100) : 0,
                ];
            }
        }
        usort($vibeDistribution, fn ($a, $b) => $b['count'] <=> $a['count']);

        return view('spots.show', [
            'spot' => $spot,
            'checkins' => $checkins,
            'hourlyProfile' => $hourlyProfile,
            'bestHour' => $bestHour,
            'peakHour' => $peakHour,
            'vibeDistribution' => $vibeDistribution,
        ]);
    }
}
