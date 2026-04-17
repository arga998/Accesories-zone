@extends('layouts.app')
@section('title', 'Cek Resi Pengiriman')
@section('content')

<div class="cek-resi-page">

    <div class="cek-resi-header">
        <h1 class="cek-resi-title">📦 Cek Resi Pengiriman</h1>
        <p class="cek-resi-sub">Lacak status pengiriman paket kamu secara real-time</p>
    </div>

    <div class="cek-resi-layout">

        {{-- ─── Form ─── --}}
        <div class="cek-resi-card">

            @if($errors->any())
                <div class="cek-resi-alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('cek-resi.post') }}">
                @csrf

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">Pilih Kurir</label>
                    <select name="kurir" class="cek-resi-select" required>
                        <option value="">-- Pilih Kurir --</option>
                        <option value="jne"      {{ old('kurir', $kurir ?? '') == 'jne'      ? 'selected' : '' }}>JNE</option>
                        <option value="jnt"      {{ old('kurir', $kurir ?? '') == 'jnt'      ? 'selected' : '' }}>J&T Express</option>
                        <option value="sicepat"  {{ old('kurir', $kurir ?? '') == 'sicepat'  ? 'selected' : '' }}>SiCepat</option>
                        <option value="spx"      {{ old('kurir', $kurir ?? '') == 'spx'      ? 'selected' : '' }}>SPX (Shopee Express)</option>
                        <option value="anteraja" {{ old('kurir', $kurir ?? '') == 'anteraja' ? 'selected' : '' }}>Anteraja</option>
                        <option value="pos"      {{ old('kurir', $kurir ?? '') == 'pos'      ? 'selected' : '' }}>POS Indonesia</option>
                        <option value="tiki"     {{ old('kurir', $kurir ?? '') == 'tiki'     ? 'selected' : '' }}>TIKI</option>
                        <option value="wahana"   {{ old('kurir', $kurir ?? '') == 'wahana'   ? 'selected' : '' }}>Wahana</option>
                        <option value="ninja"    {{ old('kurir', $kurir ?? '') == 'ninja'    ? 'selected' : '' }}>Ninja Express</option>
                    </select>
                </div>

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">Nomor Resi (AWB)</label>
                    <input type="text" name="resi" class="cek-resi-input"
                           placeholder="Masukkan nomor resi..."
                           value="{{ old('resi', $resi ?? '') }}" required>
                </div>

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">
                        5 Digit Terakhir No. HP
                        <span style="font-weight:400; color:var(--gray-mid);">(Opsional)</span>
                    </label>
                    <input type="text" name="phone" class="cek-resi-input"
                           placeholder="Contoh: 12345"
                           value="{{ old('phone') }}"
                           maxlength="5">
                    <small style="color:var(--gray-mid); font-size:12px;">
                        *Wajib untuk beberapa kurir seperti J&T
                    </small>
                </div>

                <button type="submit" class="btn-lacak-paket">
                    🔍 Lacak Paket
                </button>
            </form>
        </div>

        {{-- ─── Hasil Tracking ─── --}}
        @isset($data)
            @if(isset($data['data']))
                @php $info = $data['data']; @endphp

                    {{-- Riwayat Pengiriman --}}
                    <div class="resi-history-card">
                        <div class="resi-info-header">📋 Riwayat Pengiriman</div>
                        <div class="resi-history-list">
                            @forelse($info['history'] ?? [] as $i => $h)
                                <div class="resi-history-item {{ $i === 0 ? 'latest' : '' }}">
                                    <div class="resi-history-dot {{ $i === 0 ? 'active' : '' }}"></div>
                                    <div class="resi-history-content">
                                        <p class="resi-history-time">
                                            {{ $h['date'] ?? '' }} {{ $h['time'] ?? '' }}
                                        </p>
                                        <p class="resi-history-city">{{ $h['city'] ?? '-' }}</p>
                                        <p class="resi-history-desc">{{ $h['desc'] ?? '-' }}</p>
                                    </div>
                                </div>
                            @empty
                                <div style="padding:24px; text-align:center; color:var(--gray-mid);">
                                    Belum ada riwayat pengiriman.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

            @else
                <div class="cek-resi-alert-warning">
                    ⚠️ Resi tidak ditemukan atau kurir tidak sesuai. Pastikan nomor resi dan kurir yang dipilih sudah benar.
                </div>
            @endif
        @endisset

    </div>

</div>

@endsection