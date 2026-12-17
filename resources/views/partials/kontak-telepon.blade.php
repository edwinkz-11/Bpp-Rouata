{{-- Baris telepon, WhatsApp, dan email. Dipakai di footer, Tentang BPP, dan Kontak. --}}
<li><b class="{{ $class ?? '' }}">Telepon</b>@if ($bpp->phone)<a href="{{ $bpp->phone_url }}">{{ $bpp->phone }}</a>@else<span>Nomor telepon belum diisi</span>@endif</li>
@if ($bpp->whatsapp_url)
    <li><b class="{{ $class ?? '' }}">WhatsApp</b><a href="{{ $bpp->whatsapp_url }}" target="_blank" rel="noopener">Kirim pesan WhatsApp</a></li>
@endif
<li><b class="{{ $class ?? '' }}">Email</b>@if ($bpp->email)<a href="mailto:{{ $bpp->email }}">{{ $bpp->email }}</a>@else<span>Email belum diisi</span>@endif</li>
