@php $tipe = $tipe ?? 'text'; @endphp
<div class="field">
    <div class="label-baris">
        <label for="{{ $id }}">{{ $label }}</label>
        @isset($hint)
            <span class="hint">{{ $hint }}</span>
        @endisset
    </div>
    <div class="input-bungkus">
        <input id="{{ $id }}" name="{{ $id }}" type="{{ $tipe }}"
               value="{{ old($id) }}" placeholder="{{ $placeholder ?? '' }}" {!! $atribut ?? '' !!} required>
        @if (($ikon ?? null) === 'surat')
            <span class="ikon-input">@include('partials.ikon', ['nama' => 'surat'])</span>
        @endif
    </div>
</div>
