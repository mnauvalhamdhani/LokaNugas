@extends('layouts.app')

@section('title', 'Laporan Live — LokaNugas')

@section('content')
  <div class="title-row">
    <div>
      <h1>Laporan Live Pengunjung</h1>
      <p class="sub">Linimasa laporan kebisingan (dB), kecepatan WiFi, dan ketersediaan colokan dari seluruh lokasi.</p>
    </div>
  </div>

  {{-- Vibe Filter Count Cards --}}
  <section class="count-cards" aria-label="Filter vibe laporan">
    <a href="{{ route('checkins.index') }}" class="count-card" aria-current="{{ $vibeFilter === '' ? 'true' : 'false' }}">
      <span class="cc-label">Semua Vibe</span>
      <span class="cc-val">{{ $totalCheckins }}</span>
    </a>
    @foreach (\App\Models\SpotCheckin::VIBE_TAGS as $vKey => $vLabel)
      <a href="{{ route('checkins.index', ['vibe' => $vKey]) }}" class="count-card" aria-current="{{ $vibeFilter === $vKey ? 'true' : 'false' }}">
        <span class="cc-label">{{ $vLabel }}</span>
        <span class="cc-val">{{ (int) ($vibeCounts[$vKey] ?? 0) }}</span>
      </a>
    @endforeach
  </section>

  <div class="overview-layout">
    <section class="panel">
      <header>
        <div>
          <h2>Riwayat Check-in</h2>
          <div class="meta">Menampilkan <span class="num">{{ $checkins->total() }}</span> laporan</div>
        </div>
      </header>

      @if ($checkins->isNotEmpty())
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Spot &amp; Catatan</th>
                <th>Pelapor</th>
                <th>Vibe</th>
                <th class="n">Kebisingan</th>
                <th class="n">WiFi</th>
                <th class="n">Waktu</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($checkins as $item)
                <tr>
                  <td>
                    <a href="{{ route('spots.show', $item->spot) }}" class="spot-link">{{ $item->spot->name }}</a>
                    @if ($item->note)
                      <span class="sub" style="white-space:normal;max-width:36ch;">{{ $item->note }}</span>
                    @endif
                  </td>
                  <td>{{ $item->reporter_name }}</td>
                  <td><span class="pill accent">{{ $item->vibeLabel() }}</span></td>
                  <td class="n num">
                    <strong>{{ $item->estimated_db }} dB</strong>
                    <span class="sub">Ramai {{ $item->crowd_level }}/5</span>
                  </td>
                  <td class="n num">
                    {{ $item->wifi_mbps !== null ? $item->wifi_mbps . ' Mbps' : '–' }}
                    <span class="sub">Stab {{ $item->wifi_stability }}/5</span>
                  </td>
                  <td class="n num" style="color:var(--muted);white-space:nowrap;">
                    {{ $item->checked_in_at->format('d M, H:i') }}
                    <span class="sub">{{ $item->checked_in_at->diffForHumans() }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        @if ($checkins->hasPages())
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:12px;border-top:1px solid var(--rule);font-size:13px;">
            <span>Halaman <strong class="num">{{ $checkins->currentPage() }}</strong> dari <strong class="num">{{ $checkins->lastPage() }}</strong></span>
            <div style="display:flex;gap:8px;">
              @if ($checkins->onFirstPage())
                <span class="btn" style="opacity:0.45;pointer-events:none;">Sebelumnya</span>
              @else
                <a href="{{ $checkins->previousPageUrl() }}" class="btn">Sebelumnya</a>
              @endif
              @if ($checkins->hasMorePages())
                <a href="{{ $checkins->nextPageUrl() }}" class="btn">Berikutnya</a>
              @else
                <span class="btn" style="opacity:0.45;pointer-events:none;">Berikutnya</span>
              @endif
            </div>
          </div>
        @endif
      @else
        <div class="empty">Belum ada laporan untuk filter vibe ini.</div>
      @endif
    </section>

    <aside class="rail">
      <div class="panel">
        <header>
          <div>
            <h2>Kirim Check-in Cepat</h2>
            <div class="meta">Pilih lokasi &amp; laporkan kondisi sekarang</div>
          </div>
        </header>
        <form action="{{ route('checkins.store_feed') }}" method="POST" style="display:grid;gap:12px;">
          @csrf
          <div class="field">
            <label for="feed_spot">Lokasi Spot</label>
            <select id="feed_spot" name="spot_slug" class="input" required>
              @foreach ($spots as $sp)
                <option value="{{ $sp->slug }}">{{ $sp->name }} ({{ $sp->district }})</option>
              @endforeach
            </select>
          </div>

          <div class="field">
            <label for="feed_name">Nama Pelapor</label>
            <input id="feed_name" name="reporter_name" type="text" class="input" placeholder="Misal: Dimas A." required maxlength="60">
          </div>

          <div class="field">
            <label for="feed_vibe">Vibe</label>
            <select id="feed_vibe" name="vibe_tag" class="input" required>
              @foreach (\App\Models\SpotCheckin::VIBE_TAGS as $k => $lbl)
                <option value="{{ $k }}">{{ $lbl }}</option>
              @endforeach
            </select>
          </div>

          <div class="field">
            <label for="feed_noise">Kebisingan</label>
            <select id="feed_noise" name="noise_level" class="input" required>
              @foreach (\App\Models\SpotCheckin::NOISE_LEVELS as $lvl => $lbl)
                <option value="{{ $lvl }}" @selected($lvl === 2)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div class="field">
              <label for="feed_mbps">WiFi (Mbps)</label>
              <input id="feed_mbps" name="wifi_mbps" type="number" min="0" max="1000" class="input" placeholder="Opsional">
            </div>
            <div class="field">
              <label for="feed_stab">Stabilitas (1–5)</label>
              <select id="feed_stab" name="wifi_stability" class="input" required>
                <option value="5">5</option>
                <option value="4" selected>4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="1">1</option>
              </select>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div class="field">
              <label for="feed_outlet">Colokan</label>
              <select id="feed_outlet" name="outlet_availability" class="input" required>
                @foreach (\App\Models\SpotCheckin::OUTLET_AVAILABILITY as $val => $lbl)
                  <option value="{{ $val }}">{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="feed_crowd">Keramaian</label>
              <select id="feed_crowd" name="crowd_level" class="input" required>
                @foreach (\App\Models\SpotCheckin::CROWD_LEVELS as $val => $lbl)
                  <option value="{{ $val }}" @selected($val === 2)>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="field">
            <label for="feed_note">Catatan (opsional)</label>
            <textarea id="feed_note" name="note" rows="2" class="input" maxlength="280" placeholder="Kondisi meja, AC, atau kecepatan upload..."></textarea>
          </div>

          <button type="submit" class="btn primary lg" style="width:100%;">Kirim Laporan</button>
        </form>
      </div>
    </aside>
  </div>
@endsection
