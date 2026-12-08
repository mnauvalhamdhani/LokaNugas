@extends('layouts.app')

@section('title', 'Tambah Spot Baru — LokaNugas')

@section('content')
  <div class="title-row">
    <div>
      <h1>Daftarkan Spot Nugas Baru</h1>
      <p class="sub">Tambahkan kafe, perpustakaan, coworking, atau sudut kampus baru lengkap dengan spesifikasi colokan dan jam buka.</p>
    </div>
    <div class="title-actions">
      <a href="{{ route('spots.index') }}" class="btn">Kembali ke direktori</a>
    </div>
  </div>

  <section class="panel" style="max-width: 820px;">
    <form action="{{ route('spots.store') }}" method="POST" class="form-grid">
      @csrf

      <div class="field">
        <label for="name">Nama Spot</label>
        <input id="name" name="name" type="text" class="input" value="{{ old('name') }}" placeholder="Misal: Perpustakaan Mini Taman Cibeunying" required maxlength="120">
        @error('name')<span class="err">{{ $message }}</span>@enderror
      </div>

      <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" class="input" required>
          @foreach (\App\Models\Spot::CATEGORIES as $k => $lbl)
            <option value="{{ $k }}" @selected(old('category') === $k)>{{ $lbl }}</option>
          @endforeach
        </select>
        @error('category')<span class="err">{{ $message }}</span>@enderror
      </div>

      <div class="field">
        <label for="district">Area / Kecamatan</label>
        <input id="district" name="district" type="text" class="input" value="{{ old('district') }}" placeholder="Misal: Dago, Dipatiukur, Riau" required maxlength="80">
        @error('district')<span class="err">{{ $message }}</span>@enderror
      </div>

      <div class="field">
        <label for="address">Alamat Lengkap</label>
        <input id="address" name="address" type="text" class="input" value="{{ old('address') }}" placeholder="Jl. Contoh No. 12" required maxlength="200">
        @error('address')<span class="err">{{ $message }}</span>@enderror
      </div>

      <div class="field">
        <label for="open_time">Jam Buka</label>
        <input id="open_time" name="open_time" type="time" class="input" value="{{ old('open_time', '08:00') }}">
        @error('open_time')<span class="err">{{ $message }}</span>@enderror
      </div>

      <div class="field">
        <label for="close_time">Jam Tutup</label>
        <input id="close_time" name="close_time" type="time" class="input" value="{{ old('close_time', '22:00') }}">
        <label style="display:flex;align-items:center;gap:8px;font-weight:400;font-size:13px;margin-top:2px;">
          <input type="checkbox" name="is_24_hours" value="1" id="is_24_hours" @checked(old('is_24_hours'))>
          <span>Spot ini buka 24 jam penuh</span>
        </label>
      </div>

      <div class="field">
        <label for="power_outlets">Ketersediaan Colokan</label>
        <select id="power_outlets" name="power_outlets" class="input" required>
          @foreach (\App\Models\Spot::POWER_OUTLETS as $k => $lbl)
            <option value="{{ $k }}" @selected(old('power_outlets', 'ample') === $k)>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="ac_temp">Suhu &amp; Sirkulasi</label>
        <select id="ac_temp" name="ac_temp" class="input" required>
          @foreach (\App\Models\Spot::AC_TEMPS as $k => $lbl)
            <option value="{{ $k }}" @selected(old('ac_temp', 'cool') === $k)>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="seating_capacity">Perkiraan Kapasitas Kursi</label>
        <input id="seating_capacity" name="seating_capacity" type="number" min="4" max="1000" class="input" value="{{ old('seating_capacity', 30) }}" required>
      </div>

      <div class="field">
        <label for="coffee_price_min">Minimum Order / Harga Kopi Termurah (Rp)</label>
        <input id="coffee_price_min" name="coffee_price_min" type="number" min="0" max="500000" class="input" value="{{ old('coffee_price_min', 20000) }}">
        <span class="hint">Isi 0 jika gratis (perpustakaan/taman/selasar kampus).</span>
      </div>

      <div class="field full">
        <label for="description">Deskripsi Singkat Tempat</label>
        <textarea id="description" name="description" rows="2" class="input" maxlength="1000" placeholder="Jelaskan pembagian zona hening, pencahayaan, atau suasana umum.">{{ old('description') }}</textarea>
      </div>

      {{-- Optional First Check-in --}}
      <div class="field full" style="padding-top:10px;border-top:1px solid var(--border);">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" name="include_checkin" value="1" id="include_checkin" @checked(old('include_checkin'))>
          <span>Sertakan laporan check-in kondisi pertama sekaligus</span>
        </label>
      </div>

      <div id="initial-checkin-fields" class="full form-grid" style="display: {{ old('include_checkin') ? 'grid' : 'none' }};">
        <div class="field">
          <label for="reporter_name">Nama Pelapor</label>
          <input id="reporter_name" name="reporter_name" type="text" class="input" value="{{ old('reporter_name') }}" placeholder="Misal: Nadia K.">
        </div>
        <div class="field">
          <label for="vibe_tag">Vibe Saat Ini</label>
          <select id="vibe_tag" name="vibe_tag" class="input">
            @foreach (\App\Models\SpotCheckin::VIBE_TAGS as $k => $lbl)
              <option value="{{ $k }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="noise_level">Kebisingan</label>
          <select id="noise_level" name="noise_level" class="input">
            @foreach (\App\Models\SpotCheckin::NOISE_LEVELS as $lvl => $lbl)
              <option value="{{ $lvl }}" @selected($lvl === 2)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="wifi_mbps">Kecepatan WiFi (Mbps)</label>
          <input id="wifi_mbps" name="wifi_mbps" type="number" min="0" max="1000" class="input" value="{{ old('wifi_mbps') }}" placeholder="Opsional">
        </div>
        <div class="field">
          <label for="wifi_stability">Stabilitas WiFi (1–5)</label>
          <select id="wifi_stability" name="wifi_stability" class="input">
            <option value="5">5 — Sangat Stabil</option>
            <option value="4" selected>4 — Stabil</option>
            <option value="3">3 — Cukup</option>
            <option value="2">2 — Sering Putus</option>
            <option value="1">1 — Buruk</option>
          </select>
        </div>
        <div class="field">
          <label for="outlet_availability">Colokan Kosong</label>
          <select id="outlet_availability" name="outlet_availability" class="input">
            @foreach (\App\Models\SpotCheckin::OUTLET_AVAILABILITY as $val => $lbl)
              <option value="{{ $val }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="crowd_level">Keramaian</label>
          <select id="crowd_level" name="crowd_level" class="input">
            @foreach (\App\Models\SpotCheckin::CROWD_LEVELS as $val => $lbl)
              <option value="{{ $val }}" @selected($val === 2)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="note">Catatan</label>
          <input id="note" name="note" type="text" class="input" value="{{ old('note') }}" placeholder="Catatan kondisi awal">
        </div>
      </div>

      <div class="field full" style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
        <a href="{{ route('spots.index') }}" class="btn lg">Batal</a>
        <button type="submit" class="btn primary lg">Simpan Spot Baru</button>
      </div>
    </form>
  </section>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const chk24 = document.getElementById('is_24_hours');
    const openEl = document.getElementById('open_time');
    const closeEl = document.getElementById('close_time');
    const syncHours = () => {
      const dis = chk24?.checked;
      if (openEl) openEl.disabled = dis;
      if (closeEl) closeEl.disabled = dis;
    };
    chk24?.addEventListener('change', syncHours);
    syncHours();

    const inc = document.getElementById('include_checkin');
    const box = document.getElementById('initial-checkin-fields');
    inc?.addEventListener('change', () => {
      if (box) box.style.display = inc.checked ? 'grid' : 'none';
    });
  });
</script>
@endpush
