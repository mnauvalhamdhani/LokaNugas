@extends('layouts.app')

@section('title', 'Ringkasan — LokaNugas')

@section('content')
  <div class="title-row">
    <div>
      <h1>Kondisi Spot Nugas Hari Ini</h1>
      <p class="sub">
        @if ($quietestHour && $noisiestHour)
          Jam paling tenang pukul <strong class="num">{{ $quietestHour['label'] }}</strong> ({{ number_format($quietestHour['avg_db'], 1, ',', '.') }} dB) vs paling ramai pukul <strong class="num">{{ $noisiestHour['label'] }}</strong> ({{ number_format($noisiestHour['avg_db'], 1, ',', '.') }} dB).
        @else
          Pantauan kebisingan akustik, kestabilan WiFi, dan ketersediaan colokan dari laporan pengunjung.
        @endif
      </p>
    </div>
    <div class="title-actions">
      <a href="{{ route('spots.index') }}" class="btn">Filter direktori</a>
      <button type="button" class="btn primary" id="open-quick-checkin">+ Check-in Kondisi</button>
    </div>
  </div>

  <div class="overview-layout">
    <div class="overview-main">
      {{-- KPI Strip --}}
      <section class="kpis" aria-label="Ringkasan metrik spot">
        <div class="kpi">
          <div class="kpi-label">Spot terpantau</div>
          <div class="kpi-value num">{{ $totalSpots }}</div>
          <div class="delta"><span class="up num">{{ $openNowCount }} buka</span> saat ini</div>
        </div>
        <div class="kpi">
          <div class="kpi-label">Kebisingan rata-rata</div>
          <div class="kpi-value num">
            @if ($globalAvgDb > 0)
              {{ number_format($globalAvgDb, 1, ',', '.') }}<small>dB</small>
            @else
              –
            @endif
          </div>
          <div class="delta">
            @if ($globalAvgDb > 0)
              @php $diff = round($globalAvgDb - 55, 1); @endphp
              <span class="{{ $diff <= 0 ? 'up' : 'down' }} num">{{ $diff > 0 ? '+' : '' }}{{ number_format($diff, 1, ',', '.') }} dB</span> vs batas fokus 55 dB
            @else
              Menunggu laporan masuk
            @endif
          </div>
        </div>
        <div class="kpi">
          <div class="kpi-label">WiFi rata-rata</div>
          <div class="kpi-value num">
            @if ($globalAvgMbps > 0)
              {{ number_format($globalAvgMbps, 0, ',', '.') }}<small>Mbps</small>
            @else
              –
            @endif
          </div>
          <div class="delta">Stabilitas <span class="num">{{ number_format($globalAvgStability, 1, ',', '.') }}</span> / 5,0</div>
        </div>
        <div class="kpi">
          <div class="kpi-label">Laporan check-in</div>
          <div class="kpi-value num">{{ number_format($totalCheckins, 0, ',', '.') }}</div>
          <div class="delta">Dari pengunjung langsung</div>
        </div>
      </section>

      {{-- Main Chart: Hourly Acoustic Pattern --}}
      <section class="panel">
        <header>
          <div>
            <h2>Pola Kebisingan per Jam (07:00–23:00)</h2>
            <div class="meta">Rata-rata desibel (dB) agregasi MySQL dari seluruh laporan check-in; batang berwarna menandai jam kondusif (&le; 50 dB)</div>
          </div>
        </header>
        @if ($totalCheckins > 0)
          <div id="overview-hourly-chart" class="chart" style="min-height: 220px;"></div>
        @else
          <div class="empty">Belum ada laporan check-in untuk memetakan pola jam ramai.</div>
        @endif
      </section>

      {{-- Top Focus Spots --}}
      <section class="panel">
        <header>
          <div>
            <h2>Spot Paling Kondusif</h2>
            <div class="meta">Diurutkan berdasarkan Skor Fokus (gabungan hening, stabilitas WiFi, colokan, dan kelengangan)</div>
          </div>
          <a href="{{ route('spots.index') }}" class="btn">Lihat semua ({{ $totalSpots }})</a>
        </header>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Spot</th>
                <th>Kategori</th>
                <th class="n">Kebisingan</th>
                <th class="n">WiFi</th>
                <th>Colokan</th>
                <th class="n">Skor Fokus</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($topSpots as $spot)
                @php $noise = $spot->noiseStatus(); @endphp
                <tr>
                  <td>
                    <a href="{{ route('spots.show', $spot) }}" class="spot-link">{{ $spot->name }}</a>
                    <span class="sub">{{ $spot->district }} · {{ $spot->operatingHoursLabel() }}</span>
                  </td>
                  <td>{{ $spot->categoryLabel() }}</td>
                  <td class="n num">
                    @if ($spot->checkins_count > 0)
                      {{ number_format($spot->avg_noise_db, 1, ',', '.') }} dB
                      <span class="sub">{{ $noise['label'] }}</span>
                    @else
                      –
                    @endif
                  </td>
                  <td class="n num">
                    @if ($spot->avg_wifi_mbps > 0)
                      {{ number_format($spot->avg_wifi_mbps, 0, ',', '.') }} Mbps
                      <span class="sub">{{ number_format($spot->avg_wifi_stability, 1, ',', '.') }}/5 stabil</span>
                    @else
                      –
                    @endif
                  </td>
                  <td>{{ $spot->powerOutletLabel() }}</td>
                  <td class="n num">
                    @if ($spot->checkins_count > 0)
                      <strong>{{ number_format($spot->focus_score, 1, ',', '.') }}</strong>
                      <span class="sub">{{ $spot->checkins_count }} laporan</span>
                    @else
                      0
                    @endif
                  </td>
                  <td>
                    @if ($spot->isOpenNow())
                      <span class="pill pos">Buka</span>
                    @else
                      <span class="pill">Tutup</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7">
                    <div class="empty">Belum ada spot terdaftar.</div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>

    {{-- Right Rail: Recent Live Check-ins --}}
    <aside class="rail" aria-label="Laporan check-in terbaru">
      <div class="rail-heading">
        <span>Laporan Terbaru</span>
        <a href="{{ route('checkins.index') }}" class="btn">Semua</a>
      </div>

      <div class="panel" style="padding: 12px 16px;">
        @if ($recentCheckins->isNotEmpty())
          <div class="rows">
            @foreach ($recentCheckins as $checkin)
              @php
                $initials = collect(explode(' ', $checkin->reporter_name))
                    ->filter()
                    ->take(2)
                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                    ->implode('');
                $hue = (crc32($checkin->reporter_name) % 6) * 60;
              @endphp
              <div class="feed-row">
                <div class="avatar-pill" style="background: hsl({{ $hue }}, 55%, 92%); color: hsl({{ $hue }}, 45%, 28%);">
                  {{ $initials ?: 'AN' }}
                </div>
                <div style="min-width:0;">
                  <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                    <a href="{{ route('spots.show', $checkin->spot) }}" class="spot-link" style="font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                      {{ $checkin->spot->name }}
                    </a>
                    <span class="num" style="font-size:12px;color:var(--muted);flex:none;">{{ $checkin->estimated_db }} dB</span>
                  </div>
                  <div style="font-size:12px;color:var(--muted);margin-top:2px;">
                    {{ $checkin->reporter_name }} · {{ $checkin->vibeLabel() }} · {{ $checkin->checked_in_at->diffForHumans() }}
                  </div>
                  @if ($checkin->note)
                    <p style="font-size:13px;color:var(--text);margin-top:5px;line-height:1.4;">{{ $checkin->note }}</p>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="empty">Belum ada laporan check-in.</div>
        @endif
      </div>

      <div class="panel" style="padding: 14px 16px;">
        <div style="font-weight:600;margin-bottom:4px;">Lagi di tempat nugas?</div>
        <p style="font-size:13px;color:var(--muted);margin-bottom:12px;">Bantu teman lain tahu apakah colokan masih kosong dan suasananya kondusif sekarang.</p>
        <a href="{{ route('spots.create') }}" class="btn ink" style="width:100%;">Daftarkan Spot Baru</a>
      </div>
    </aside>
  </div>

  {{-- Quick Check-in Modal --}}
  <div class="modal-backdrop" id="quick-checkin-modal" aria-hidden="true" role="dialog" aria-labelledby="quick-checkin-title">
    <div class="modal-card">
      <div class="modal-head">
        <h2 id="quick-checkin-title">Check-in Kondisi Spot</h2>
        <button type="button" class="btn" id="close-quick-checkin">Tutup</button>
      </div>
      <form action="{{ route('checkins.store_feed') }}" method="POST" class="form-grid">
        @csrf
        <div class="field full">
          <label for="qc-spot">Pilih Spot</label>
          <select id="qc-spot" name="spot_slug" class="input" required>
            @foreach ($allSpotsForModal as $sp)
              <option value="{{ $sp->slug }}">{{ $sp->name }} ({{ $sp->district }})</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="qc-name">Nama Pelapor</label>
          <input id="qc-name" name="reporter_name" type="text" class="input" placeholder="Misal: Raka P." required maxlength="60">
        </div>

        <div class="field">
          <label for="qc-vibe">Vibe Saat Ini</label>
          <select id="qc-vibe" name="vibe_tag" class="input" required>
            @foreach (\App\Models\SpotCheckin::VIBE_TAGS as $k => $lbl)
              <option value="{{ $k }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="qc-noise">Tingkat Kebisingan</label>
          <select id="qc-noise" name="noise_level" class="input" required>
            @foreach (\App\Models\SpotCheckin::NOISE_LEVELS as $lvl => $lbl)
              <option value="{{ $lvl }}" @selected($lvl === 2)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="qc-db">Estimasi dB (opsional)</label>
          <input id="qc-db" name="estimated_db" type="number" min="30" max="100" class="input" placeholder="Misal: 48">
        </div>

        <div class="field">
          <label for="qc-mbps">Kecepatan WiFi Mbps (opsional)</label>
          <input id="qc-mbps" name="wifi_mbps" type="number" min="0" max="1000" class="input" placeholder="Misal: 65">
        </div>

        <div class="field">
          <label for="qc-stab">Stabilitas WiFi (1–5)</label>
          <select id="qc-stab" name="wifi_stability" class="input" required>
            <option value="5">5 — Sangat Stabil</option>
            <option value="4" selected>4 — Stabil</option>
            <option value="3">3 — Cukup</option>
            <option value="2">2 — Sering Putus</option>
            <option value="1">1 — Tidak Terpakai</option>
          </select>
        </div>

        <div class="field">
          <label for="qc-outlet">Ketersediaan Colokan</label>
          <select id="qc-outlet" name="outlet_availability" class="input" required>
            @foreach (\App\Models\SpotCheckin::OUTLET_AVAILABILITY as $val => $lbl)
              <option value="{{ $val }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="qc-crowd">Keramaian Ruangan</label>
          <select id="qc-crowd" name="crowd_level" class="input" required>
            @foreach (\App\Models\SpotCheckin::CROWD_LEVELS as $val => $lbl)
              <option value="{{ $val }}" @selected($val === 2)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="field full">
          <label for="qc-note">Catatan Singkat (opsional)</label>
          <textarea id="qc-note" name="note" rows="2" class="input" maxlength="280" placeholder="Misal: Lantai 2 tenang, AC sejuk, sisa 4 colokan di dekat jendela."></textarea>
        </div>

        <div class="field full" style="display:flex;justify-content:flex-end;gap:8px;">
          <button type="submit" class="btn primary lg">Kirim Laporan Check-in</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('quick-checkin-modal');
    document.getElementById('open-quick-checkin')?.addEventListener('click', () => {
      modal?.classList.add('open');
      modal?.setAttribute('aria-hidden', 'false');
    });
    document.getElementById('close-quick-checkin')?.addEventListener('click', () => {
      modal?.classList.remove('open');
      modal?.setAttribute('aria-hidden', 'true');
    });
    modal?.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
      }
    });

    const chartEl = document.getElementById('overview-hourly-chart');
    if (!chartEl || typeof Charts === 'undefined') return;

    const hourly = @json($hourlyOverview);
    const labels = hourly.map(h => h.label);
    const values = hourly.map(h => h.avg_db ?? 0);
    const highlightIndices = hourly
      .map((h, i) => (h.reports > 0 && h.avg_db <= 50 ? i : -1))
      .filter(i => i >= 0);
    const dimIndices = hourly
      .map((h, i) => (h.reports === 0 ? i : -1))
      .filter(i => i >= 0);

    Charts.bars(chartEl, {
      labels,
      values,
      height: 230,
      highlight: highlightIndices,
      dim: dimIndices,
      format: (v) => v > 0 ? `${v.toFixed(1)} dB` : 'Belum ada data',
      tickFormat: (v) => `${Math.round(v)} dB`,
      reference: { value: 55, label: '55 dB · Batas fokus' },
    });
  });
</script>
@endpush
