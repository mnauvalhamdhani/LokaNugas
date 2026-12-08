<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Spot extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'cafe' => 'Kafe',
        'library' => 'Perpustakaan',
        'coworking' => 'Coworking',
        'campus_corner' => 'Sudut Kampus',
        'public_park' => 'Taman & Terbuka',
    ];

    public const POWER_OUTLETS = [
        'every_seat' => 'Tiap Meja Ada',
        'ample' => 'Melimpah',
        'limited' => 'Terbatas',
        'none' => 'Tidak Ada',
    ];

    public const AC_TEMPS = [
        'cold' => 'AC Dingin (<20°C)',
        'cool' => 'Sejuk (21–24°C)',
        'breezy' => 'Semi-Outdoor / Kipas',
        'outdoor' => 'Terbuka',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'district',
        'address',
        'open_time',
        'close_time',
        'is_24_hours',
        'power_outlets',
        'seating_capacity',
        'ac_temp',
        'coffee_price_min',
        'description',
        'avg_noise_db',
        'avg_wifi_mbps',
        'avg_wifi_stability',
        'avg_crowd_level',
        'focus_score',
        'checkins_count',
        'last_checkin_at',
    ];

    protected function casts(): array
    {
        return [
            'is_24_hours' => 'boolean',
            'seating_capacity' => 'integer',
            'coffee_price_min' => 'integer',
            'avg_noise_db' => 'float',
            'avg_wifi_mbps' => 'float',
            'avg_wifi_stability' => 'float',
            'avg_crowd_level' => 'float',
            'focus_score' => 'float',
            'checkins_count' => 'integer',
            'last_checkin_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function checkins(): HasMany
    {
        return $this->hasMany(SpotCheckin::class);
    }

    public function latestCheckins(): HasMany
    {
        return $this->hasMany(SpotCheckin::class)->orderByDesc('checked_in_at');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function powerOutletLabel(): string
    {
        return self::POWER_OUTLETS[$this->power_outlets] ?? ucfirst($this->power_outlets);
    }

    public function acTempLabel(): string
    {
        return self::AC_TEMPS[$this->ac_temp] ?? ucfirst($this->ac_temp);
    }

    public function operatingHoursLabel(): string
    {
        if ($this->is_24_hours) {
            return 'Buka 24 jam';
        }

        $open = substr((string) $this->open_time, 0, 5);
        $close = substr((string) $this->close_time, 0, 5);

        return "{$open}–{$close}";
    }

    public function isOpenNow(?CarbonInterface $at = null): bool
    {
        if ($this->is_24_hours) {
            return true;
        }

        $now = $at ?? now();
        $current = $now->format('H:i:s');
        $open = (string) $this->open_time;
        $close = (string) $this->close_time;

        if ($close > $open) {
            return $current >= $open && $current <= $close;
        }

        // Overnight schedule (e.g. 09:00 to 02:00)
        return $current >= $open || $current <= $close;
    }

    /**
     * @return array{label: string, tone: string}
     */
    public function noiseStatus(): array
    {
        if ($this->checkins_count === 0) {
            return ['label' => 'Belum ada data', 'tone' => 'neutral'];
        }

        if ($this->avg_noise_db <= 46) {
            return ['label' => 'Hening', 'tone' => 'pos'];
        }

        if ($this->avg_noise_db <= 56) {
            return ['label' => 'Tenang', 'tone' => 'pos'];
        }

        if ($this->avg_noise_db <= 65) {
            return ['label' => 'Sedang', 'tone' => 'warn'];
        }

        return ['label' => 'Berisik', 'tone' => 'neg'];
    }

    /**
     * @return array{label: string, tone: string}
     */
    public function crowdStatus(): array
    {
        if ($this->checkins_count === 0) {
            return ['label' => 'Belum ada data', 'tone' => 'neutral'];
        }

        if ($this->avg_crowd_level <= 2.2) {
            return ['label' => 'Leluasa', 'tone' => 'pos'];
        }

        if ($this->avg_crowd_level <= 3.5) {
            return ['label' => 'Sedang', 'tone' => 'warn'];
        }

        return ['label' => 'Padat', 'tone' => 'neg'];
    }

    /**
     * Recalculate cached aggregate metrics atomically from MySQL check-in rows.
     */
    public function recalculateAggregates(): void
    {
        $stats = $this->checkins()
            ->selectRaw('
                COUNT(*) as total_count,
                COALESCE(AVG(estimated_db), 0) as mean_db,
                COALESCE(AVG(NULLIF(wifi_mbps, 0)), 0) as mean_mbps,
                COALESCE(AVG(wifi_stability), 0) as mean_stability,
                COALESCE(AVG(crowd_level), 0) as mean_crowd,
                MAX(checked_in_at) as latest_at
            ')
            ->first();

        $count = (int) ($stats->total_count ?? 0);

        if ($count === 0) {
            $this->update([
                'avg_noise_db' => 0,
                'avg_wifi_mbps' => 0,
                'avg_wifi_stability' => 0,
                'avg_crowd_level' => 0,
                'focus_score' => 0,
                'checkins_count' => 0,
                'last_checkin_at' => null,
            ]);

            return;
        }

        $avgDb = round((float) $stats->mean_db, 1);
        $avgMbps = round((float) $stats->mean_mbps, 1);
        $avgStability = round((float) $stats->mean_stability, 2);
        $avgCrowd = round((float) $stats->mean_crowd, 2);

        $quietComponent = max(0.0, min(100.0, ((80.0 - $avgDb) / 45.0) * 100.0));
        $wifiComponent = max(0.0, min(100.0, (($avgStability - 1.0) / 4.0) * 100.0));
        $outletComponent = match ($this->power_outlets) {
            'every_seat' => 100.0,
            'ample' => 82.0,
            'limited' => 45.0,
            default => 10.0,
        };
        $crowdComponent = max(0.0, min(100.0, ((5.0 - $avgCrowd) / 4.0) * 100.0));

        $focusScore = round(
            ($quietComponent * 0.40) +
            ($wifiComponent * 0.25) +
            ($outletComponent * 0.20) +
            ($crowdComponent * 0.15),
            1
        );

        $this->update([
            'avg_noise_db' => $avgDb,
            'avg_wifi_mbps' => $avgMbps,
            'avg_wifi_stability' => $avgStability,
            'avg_crowd_level' => $avgCrowd,
            'focus_score' => $focusScore,
            'checkins_count' => $count,
            'last_checkin_at' => $stats->latest_at,
        ]);
    }

    /**
     * Build hourly crowd & acoustic profile directly from MySQL check-ins.
     *
     * @return array<int, array{hour: int, label: string, avg_db: float|null, avg_crowd: float|null, count: int}>
     */
    public function hourlyProfile(): array
    {
        $rows = DB::table('spot_checkins')
            ->selectRaw('checkin_hour, AVG(estimated_db) as avg_db, AVG(crowd_level) as avg_crowd, COUNT(*) as total')
            ->where('spot_id', $this->id)
            ->groupBy('checkin_hour')
            ->get()
            ->keyBy('checkin_hour');

        $startHour = $this->is_24_hours ? 0 : max(6, (int) substr((string) $this->open_time, 0, 2));
        $closeHourRaw = (int) substr((string) $this->close_time, 0, 2);
        $endHour = $this->is_24_hours ? 23 : ($closeHourRaw < $startHour ? 23 : min(23, $closeHourRaw));

        $profile = [];
        for ($h = $startHour; $h <= $endHour; $h++) {
            $row = $rows->get($h);
            $profile[] = [
                'hour' => $h,
                'label' => sprintf('%02d:00', $h),
                'avg_db' => $row ? round((float) $row->avg_db, 1) : null,
                'avg_crowd' => $row ? round((float) $row->avg_crowd, 2) : null,
                'count' => $row ? (int) $row->total : 0,
            ];
        }

        return $profile;
    }
}
