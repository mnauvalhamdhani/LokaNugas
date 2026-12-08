@extends('layouts.app')

@section('title', 'Direktori Spot — LokaNugas')

@section('content')
  <div class="title-row">
    <div>
      <h1>Direktori Spot Nugas</h1>
      <p class="sub">Filter tempat berdasarkan batas kebisingan (dB), jumlah colokan, kestabilan WiFi, dan jam operasional.</p>
    </div>
    <div class="title-actions">
      <a href="{{ route('spots.create') }}" class="btn primary">+ Tambah Spot Baru</a>
    </div>
  </div>

  {{-- Category Count Filter Cards --}}
  <section class="count-cards" aria-label="Filter kategori spot">
    <a href="{{ route('spots.index', array_filter(array_merge($filters, ['category' => null]))) }}"
       class="count-card"
       aria-current="{{ $filters['category'] === '' ? 'true' : 'false' }}">
      <span class="cc-label">Semua Spot</span>
      <span class="cc-val">{{ $categoryCounts['all'] }}</span>
    </a>
    @foreach (\App\Models\Spot::CATEGORIES as $catKey => $catLabel)
      <a href="{{ route('spots.index', array_filter(array_merge($filters, ['category' => $catKey]))) }}"
         class="count-card"
         aria-current="{{ $filters['category'] === $catKey ? 'true' : 'false' }}">
        <span class="cc-label">{{ $catLabel }}</span>
        <span class="cc-val">{{ $categoryCounts[$catKey] }}</span>
      </a>
    @endforeach
  </section>

  {{-- Multi-criteria Filter Bar --}}
  <form method="GET" action="{{ route('spots.index') }}" class="filters">
    @if ($filters['category'] !== '')
      <input type="hidden" name="category" value="{{ $filters['category'] }}">
    @endif

    <input type="search" name="q" value="{{ $filters['q'] }}" class="input search-input" placeholder="Cari nama kafe, jalan, atau area...">

    <select name="district" class="input" aria-label="Area">
      <option value="">Semua area</option>
      @foreach ($districts as $dist)
        <option value="{{ $dist }}" @selected($filters['district'] === $dist)>{{ $dist }}</option>
      @endforeach
    </select>

    <select name="noise" class="input" aria-label="Kebisingan">
      <option value="">Semua kebisingan</option>
      <option value="quiet" @selected($filters['noise'] === 'quiet')>Hening (&le; 50 dB)</option>
      <option value="moderate" @selected($filters['noise'] === 'moderate')>Tenang–Sedang (&le; 62 dB)</option>
    </select>

    <select name="outlets" class="input" aria-label="Colokan">
      <option value="">Semua colokan</option>
      <option value="every_seat" @selected($filters['outlets'] === 'every_seat')>Tiap meja ada</option>
      <option value="ample_plus" @selected($filters['outlets'] === 'ample_plus')>Colokan melimpah</option>
    </select>

    <select name="wifi" class="input" aria-label="WiFi">
      <option value="">Semua WiFi</option>
      <option value="stable" @selected($filters['wifi'] === 'stable')>Stabil (&ge; 4.0/5)</option>
      <option value="fast" @selected($filters['wifi'] === 'fast')>Cepat (&ge; 50 Mbps)</option>
    </select>

    <select name="hours" class="input" aria-label="Jam buka">
      <option value="">Semua jam</option>
      <option value="open_now" @selected($filters['hours'] === 'open_now')>Buka sekarang</option>
      <option value="late_night" @selected($filters['hours'] === 'late_night')>Buka malam / 24 jam</option>
    </select>

    <select name="sort" class="input" aria-label="Urutkan">
      <option value="focus" @selected($filters['sort'] === 'focus')>Urut: Skor Fokus</option>
      <option value="quietest" @selected($filters['sort'] === 'quietest')>Urut: Paling Hening</option>
      <option value="fastest_wifi" @selected($filters['sort'] === 'fastest_wifi')>Urut: WiFi Tercepat</option>
      <option value="latest" @selected($filters['sort'] === 'latest')>Urut: Check-in Terbaru</option>
    </select>

    <button type="submit" class="btn ink">Terapkan</button>
    @if (collect($filters)->except('sort')->filter()->isNotEmpty())
      <a href="{{ route('spots.index') }}" class="btn">Reset</a>
    @endif
  </form>

  {{-- Directory Table --}}
  <section class="panel">
    <header>
      <div>
        <h2>Daftar Spot Sesuai Kriteria</h2>
        <div class="meta">Menampilkan <span class="num">{{ $spots->count() }}</span> lokasi</div>
      </div>
    </header>

    @if ($spots->isNotEmpty())
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nama Spot</th>
              <th>Area &amp; Jam</th>
              <th class="n">Kebisingan</th>
              <th class="n">WiFi</th>
              <th>Colokan &amp; AC</th>
              <th class="n">Min. Order</th>
              <th class="n">Skor Fokus</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($spots as $spot)
              @php
                $noise = $spot->noiseStatus();
                $crowd = $spot->crowdStatus();
              @endphp
              <tr>
                <td>
                  <a href="{{ route('spots.show', $spot) }}" class="spot-link">{{ $spot->name }}</a>
                  <span class="sub">{{ $spot->categoryLabel() }} · {{ $spot->address }}</span>
                </td>
                <td>
                  <span>{{ $spot->district }}</span>
                  <span class="sub num">{{ $spot->operatingHoursLabel() }}</span>
                </td>
                <td class="n num">
                  @if ($spot->checkins_count > 0)
                    <strong>{{ number_format($spot->avg_noise_db, 1, ',', '.') }} dB</strong>
                    <span class="sub"><span class="pill {{ $noise['tone'] }}">{{ $noise['label'] }}</span></span>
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
                <td>
                  <span>{{ $spot->powerOutletLabel() }}</span>
                  <span class="sub">{{ $spot->acTempLabel() }}</span>
                </td>
                <td class="n num">
                  @if ($spot->coffee_price_min === 0)
                    Gratis
                  @else
                    Rp{{ number_format($spot->coffee_price_min, 0, ',', '.') }}
                  @endif
                </td>
                <td class="n num">
                  @if ($spot->checkins_count > 0)
                    <strong>{{ number_format($spot->focus_score, 1, ',', '.') }}</strong>
                    <span class="sub">{{ $crowd['label'] }} · {{ $spot->checkins_count }}x</span>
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
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty">
        <div>Tidak ada spot yang memenuhi kombinasi filter ini.</div>
        <a href="{{ route('spots.index') }}" class="btn">Tampilkan semua spot</a>
      </div>
    @endif
  </section>
@endsection
