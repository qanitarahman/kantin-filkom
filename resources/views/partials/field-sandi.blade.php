<div class="field">
    <div class="label-baris">
        <label for="{{ $id }}">{{ $label }}</label>
        @isset($hint)
            <span class="hint">{{ $hint }}</span>
        @endisset
    </div>
    <div class="input-bungkus">
        <input id="{{ $id }}" name="{{ $id }}" type="password"
               placeholder="{{ $placeholder ?? 'Masukkan kata sandi' }}"
               autocomplete="{{ $auto ?? 'current-password' }}" required>
        <button type="button" class="ikon-input" data-lihat="{{ $id }}" aria-label="Tampilkan kata sandi">
            <span class="tutup">@include('partials.ikon', ['nama' => 'mata-tutup'])</span>
            <span class="buka">@include('partials.ikon', ['nama' => 'mata'])</span>
        </button>
    </div>
</div>
