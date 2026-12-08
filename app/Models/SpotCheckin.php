<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpotCheckin extends Model
{
    use HasFactory;

    public const VIBE_TAGS = [
        'deep_work' => 'Deep Work',
        'casual_laptop' => 'Skripsi / Laptop Santai',
        'meeting_online' => 'Meeting Online',
        'diskusi_santai' => 'Diskusi Kelompok',
        'crowded_noisy' => 'Ramai / Bising',
    ];

    public const NOISE_LEVELS = [
        1 => 'Hening (<45 dB)',
        2 => 'Tenang (45–54 dB)',
        3 => 'Sedang (55–64 dB)',
        4 => 'Ramai (65–74 dB)',
        5 => 'Berisik (75+ dB)',
    ];

    public const OUTLET_AVAILABILITY = [
        3 => 'Banyak Kosong',
        2 => 'Sisa Sedikit',
        1 => 'Penuh / Rebutan',
    ];

    public const CROWD_LEVELS = [
        1 => 'Sepi (<25%)',
        2 => 'Leluasa (25–45%)',
        3 => 'Sedang (46–70%)',
        4 => 'Ramai (71–90%)',
        5 => 'Penuh Sesak (>90%)',
    ];

    protected $fillable = [
        'spot_id',
        'reporter_name',
        'vibe_tag',
        'noise_level',
        'estimated_db',
        'wifi_mbps',
        'wifi_stability',
        'outlet_availability',
        'crowd_level',
        'checkin_hour',
        'note',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'noise_level' => 'integer',
            'estimated_db' => 'integer',
            'wifi_mbps' => 'integer',
            'wifi_stability' => 'integer',
            'outlet_availability' => 'integer',
            'crowd_level' => 'integer',
            'checkin_hour' => 'integer',
            'checked_in_at' => 'datetime',
        ];
    }

    public function spot(): BelongsTo
    {
        return $this->belongsTo(Spot::class);
    }

    public function vibeLabel(): string
    {
        return self::VIBE_TAGS[$this->vibe_tag] ?? ucfirst($this->vibe_tag);
    }

    public function noiseLabel(): string
    {
        return self::NOISE_LEVELS[$this->noise_level] ?? 'Sedang';
    }

    public function outletLabel(): string
    {
        return self::OUTLET_AVAILABILITY[$this->outlet_availability] ?? 'Terbatas';
    }

    public function crowdLabel(): string
    {
        return self::CROWD_LEVELS[$this->crowd_level] ?? 'Sedang';
    }

    public static function defaultDbForNoiseLevel(int $level): int
    {
        return match ($level) {
            1 => 39,
            2 => 48,
            3 => 58,
            4 => 68,
            default => 78,
        };
    }
}
