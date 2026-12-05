@props(['target' => 'password', 'confirm' => null, 'gate' => false, 'title' => 'Syarat kata sandi kuat'])

<div class="pw-checklist" data-pw-checklist data-target="{{ $target }}" @if ($confirm) data-confirm="{{ $confirm }}" @endif @if ($gate) data-gate @endif>
    <div class="pw-checklist-head">
        <span>{{ $title }}</span>
        <strong data-pw-label aria-live="polite">Belum diisi</strong>
    </div>
    <div class="pw-meter" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <ul class="pw-rules">
        <li data-rule="length"><span class="pw-tick" aria-hidden="true"></span>Minimal 8 karakter</li>
        <li data-rule="upper"><span class="pw-tick" aria-hidden="true"></span>Huruf besar (A–Z)</li>
        <li data-rule="lower"><span class="pw-tick" aria-hidden="true"></span>Huruf kecil (a–z)</li>
        <li data-rule="number"><span class="pw-tick" aria-hidden="true"></span>Angka (0–9)</li>
        <li data-rule="symbol"><span class="pw-tick" aria-hidden="true"></span>Simbol (! @ # $ % dll.)</li>
        @if ($confirm)
            <li data-rule="match"><span class="pw-tick" aria-hidden="true"></span>Konfirmasi kata sandi cocok</li>
        @endif
    </ul>
</div>
