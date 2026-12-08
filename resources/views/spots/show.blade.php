@extends('layouts.app')

@section('title', $spot->name . ' — LokaNugas')

@section('content')
  @php
    $noise = $spot->noiseStatus();
    $crowd = $spot->crowdStatus();
  @endphp

  {{-- Object Header Card --}}
  <section class="object-header" aria-label="Ringkasan objek spot">
    <div class="object-header-left">
      <div class="spot-cover" title="Rata-rata kebisingan">
        <span class="db-num">{{ $spot->checkins_count > 0 ? number_format($spot->avg_noise_db, 0) : '–' }}</span>
        <span class="db-unit">dB</span>
      </div>
      <div style="min-width:0;">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          <h1 class="object-title">{{ $spot->name }}</h1>
          @if ($spot->isOpenNow())
            <span class="pill pos">Buka Sekarang</span>
          @else
            <span class="pill">Sedang Tutup</span>
          @endif
          <span class="pill {{ $noise['tone'] }}">{{ $noise['label'] }}</span>
        </div>
        <div class="object-meta">
          <span>{{ $spot->categoryLabel() }}</span>
          <span>·</span>
          <span>{{ $spot->address }} ({{ $spot->district }})</span>
          <span>·</span>
          <span class="num">{{ $spot->operatingHoursLabel() }}</span>
          <span>·</span>
          <span>{{ $spot->acTempLabel() }}</span>
          <span>·</span>
          <span class="num">{{ $spot->coffee_price_min === 0 ? 'Gratis masuk' : 'Min. Rp' . number_format($spot->coffee_price_min, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>

    <div class="title-actions">
      <a href="{{ route('spots.index') }}" class="btn">Kembali</a>
      <a href="#checkin-form" class="btn primary">+ Check-in Kondisi</a>
    </div>
  </section>

  @if ($spot->description)
    <p style="color:var(--muted);margin-bottom:16px;max-width:78ch;">{{ $spot->description }}</p>
  @endif

  {{-- 6-column Detail Grid --}}
  <div class="grid-6">
    {{-- 3 KPI Tiles (2 cols each) --}}
    <div class="panel span-2">
      <div class="kpi-label">Skor Fokus</div>
      <div class="kpi-value num">
        {{ $spot->checkins_count > 0 ? number_format($spot->focus_score, 1, ',', '.') : '0' }}<small>/ 100</small>
      </div>
      <div class="delta">Dari <span class="num">{{ $spot->checkins_count }}</span> laporan check-in</div>
    </div>

    <div class="panel span-2">
      <div class="kpi-label">Kebisingan &amp; Kepadatan</div>
      <div class="kpi-value num">
        @if ($spot->checkins_count > 0)
          {{ number_format($spot->avg_noise_db, 1, ',', '.') }}<small>dB</small>
        @else
          –
        @endif
      </div>
      <div class="delta">
        Keramaian <span class="num">{{ $spot->checkins_count > 0 ? number_format($spot->avg_crowd_level, 1, ',', '.') . '/5' : '–' }}</span> ({{ $crowd['label'] }})
      </div>
    </div>

    <div class="panel span-2">
      <div class="kpi-label">WiFi &amp; Colokan</div>
      <div class="kpi-value num">
        @if ($spot->avg_wifi_mbps > 0)
          {{ number_format($spot->avg_wifi_mbps, 0, ',', '.') }}<small>Mbps</small>
        @else
          –
        @endif
      </div>
      <div class="delta">
        {{ $spot->powerOutletLabel() }} · {{ $spot->seating_capacity }} kursi
      </div>
    </div>

    {{-- Main Chart (4 cols): Hourly Crowd & Noise Profile --}}
    <section class="panel span-4">
      <header>
        <div>
          <h2>Profil Jam Rawan Ramai &amp; Kebisingan</h2>
          <div class="meta">
            @if ($bestHour && $peakHour)
              Paling kondusif pukul <strong class="num">{{ $bestHour['label'] }}</strong> ({{ number_format($bestHour['avg_db'], 1, ',', '.') }} dB) · Paling ramai pukul <strong class="num">{{ $peakHour['label'] }}</strong> ({{ number_format($peakHour['avg_db'], 1, ',', '.') }} dB)
            @else
              Grafik per jam akan terbentuk otomatis setelah ada check-in pengunjung
            @endif
          </div>
        </div>
      </header>

      @if ($spot->checkins_count > 0)
        <div id="spot-hourly-chart" class="chart" style="min-height: 220px;"></div>
      @else
        <div class="empty">Belum ada data historis per jam untuk spot ini. Jadilah yang pertama check-in!</div>
      @endif
    </section>

    {{-- Side Breakdown (2 cols): Vibe Distribution --}}
    <section class="panel span-2">
      <header>
        <div>
          <h2>Distribusi Vibe</h2>
          <div class="meta">Berdasarkan laporan pengunjung</div>
        </div>
      </header>

      @if (! empty($vibeDistribution))
        <div style="display:grid;gap:12px;">
          @foreach ($vibeDistribution as $row)
            <div>
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px;">
                <span>{{ $row['label'] }}</span>
                <span class="num" style="color:var(--muted);">{{ $row['count'] }} ({{ $row['pct'] }}%)</span>
              </div>
              <div class="track">
                <span style="width: {{ $row['pct'] }}%;"></span>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty">Belum ada catatan vibe.</div>
      @endif
    </section>

    {{-- Check-in Form (2 cols) --}}
    <section class="panel span-2" id="checkin-form">
      <header>
        <div>
          <h2>Lapor Kondisi Sekarang</h2>
          <div class="meta">Update dB, WiFi, &amp; sisa colokan</div>
        </div>
      </header>

      <form action="{{ route('spots.checkins.store', $spot) }}" method="POST" style="display:grid;gap:12px;">
        @csrf
        <div class="field">
          <label for="reporter_name">Nama Kamu</label>
          <input id="reporter_name" name="reporter_name" type="text" class="input" value="{{ old('reporter_name') }}" placeholder="Misal: Raka P." required maxlength="60">
        </div>

        <div class="field">
          <label for="vibe_tag">Vibe Ruangan</label>
          <select id="vibe_tag" name="vibe_tag" class="input" required>
            @foreach (\App\Models\SpotCheckin::VIBE_TAGS as $k => $lbl)
              <option value="{{ $k }}" @selected(old('vibe_tag') === $k)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="noise_level">Tingkat Kebisingan</label>
          <select id="noise_level" name="noise_level" class="input" required>
            @foreach (\App\Models\SpotCheckin::NOISE_LEVELS as $lvl => $lbl)
              <option value="{{ $lvl }}" @selected((int) old('noise_level', 2) === $lvl)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="field">
            <label for="estimated_db">Angka dB</label>
            <input id="estimated_db" name="estimated_db" type="number" min="30" max="100" class="input" value="{{ old('estimated_db') }}" placeholder="Otomatis">
          </div>
          <div class="field">
            <label for="wifi_mbps">WiFi (Mbps)</label>
            <input id="wifi_mbps" name="wifi_mbps" type="number" min="0" max="1000" class="input" value="{{ old('wifi_mbps') }}" placeholder="Opsional">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="field">
            <label for="wifi_stability">Stabilitas WiFi</label>
            <select id="wifi_stability" name="wifi_stability" class="input" required>
              <option value="5" @selected((int) old('wifi_stability', 4) === 5)>5 · Stabil</option>
              <option value="4" @selected((int) old('wifi_stability', 4) === 4)>4 · Lancar</option>
              <option value="3" @selected((int) old('wifi_stability', 4) === 3)>3 · Cukup</option>
              <option value="2" @selected((int) old('wifi_stability', 4) === 2)>2 · Putus2</option>
              <option value="1" @selected((int) old('wifi_stability', 4) === 1)>1 · Buruk</option>
            </select>
          </div>
          <div class="field">
            <label for="outlet_availability">Colokan</label>
            <select id="outlet_availability" name="outlet_availability" class="input" required>
              @foreach (\App\Models\SpotCheckin::OUTLET_AVAILABILITY as $val => $lbl)
                <option value="{{ $val }}" @selected((int) old('outlet_availability', 3) === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="field">
          <label for="crowd_level">Kepadatan Pengunjung</label>
          <select id="crowd_level" name="crowd_level" class="input" required>
            @foreach (\App\Models\SpotCheckin::CROWD_LEVELS as $val => $lbl)
              <option value="{{ $val }}" @selected((int) old('crowd_level', 2) === $val)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="note">Catatan Lapangan</label>
          <textarea id="note" name="note" rows="2" class="input" maxlength="280" placeholder="Ceritakan posisi duduk terbaik, suhu AC, atau kecepatan upload.">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="btn primary lg" style="width:100%;">Kirim Check-in</button>
      </form>
    </section>

    {{-- Recent Check-ins Log (4 cols) --}}
    <section class="panel span-4">
      <header>
        <div>
          <h2>Riwayat Laporan Pengunjung</h2>
          <div class="meta">Menampilkan {{ $checkins->count() }} laporan terakhir</div>
        </div>
      </header>

      @if ($checkins->isNotEmpty())
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Pelapor &amp; Catatan</th>
                <th>Vibe</th>
                <th class="n">Kebisingan</th>
                <th class="n">WiFi</th>
                <th>Colokan</th>
                <th class="n">Waktu</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($checkins as $item)
                <tr>
                  <td>
                    <strong>{{ $item->reporter_name }}</strong>
                    @if ($item->note)
                      <span class="sub" style="white-space:normal;max-width:34ch;">{{ $item->note }}</span>
                    @endif
                  </td>
                  <td><span class="pill accent">{{ $item->vibeLabel() }}</span></td>
                  <td class="n num">
                    <strong>{{ $item->estimated_db }} dB</strong>
                    <span class="sub">Ramai {{ $item->crowd_level }}/5</span>
                  </td>
                  <td class="n num">
                    @if ($item->wifi_mbps !== null)
                      {{ $item->wifi_mbps }} Mbps
                    @else
                      –
                    @endif
                    <span class="sub">Stab {{ $item->wifi_stability }}/5</span>
                  </td>
                  <td>{{ $item->outletLabel() }}</td>
                  <td class="n num" style="color:var(--muted);white-space:nowrap;">
                    {{ $item->checked_in_at->format('H:i') }}
                    <span class="sub">{{ $item->checked_in_at->diffForHumans() }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="empty">Belum ada laporan check-in untuk spot ini.</div>
      @endif
    </section>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('spot-hourly-chart');
    if (!el || typeof Charts === 'undefined') return;

    const profile = @json($hourlyProfile);
    const labels = profile.map(p => p.label);
    const values = profile.map(p => p.avg_db ?? 0);
    const highlightIndices = profile
      .map((p, i) => (p.count > 0 && p.avg_db <= 50 ? i : -1))
      .filter(i => i >= 0);
    const dimIndices = profile
      .map((p, i) => (p.count === 0 ? i : -1))
      .filter(i => i >= 0);

    Charts.bars(el, {
      labels,
      values,
      height: 230,
      highlight: highlightIndices,
      dim: dimIndices,
      format: (v) => v > 0 ? `${v.toFixed(1)} dB` : 'Belum ada laporan',
      tickFormat: (v) => `${Math.round(v)} dB`,
      reference: { value: 55, label: '55 dB · Batas fokus' },
    });
  });
</script>
@endpush
