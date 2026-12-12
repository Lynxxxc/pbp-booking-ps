<div style="font-family:Arial,sans-serif;max-width:560px;margin:0 auto;padding:24px;color:#10131a">
    <h2 style="color:#0b2ea6">Save Point PlayStation</h2>
    <p>Halo {{ $penyewa->name }},</p>

    @if ($status === 'diminta')
        <p>Permintaan refund kamu sudah kami terima dan sedang diperiksa pegawai.</p>
    @elseif ($status === 'disetujui')
        <p>Kabar baik — refund kamu <strong>disetujui</strong>. Dana sebesar
        <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
        dikembalikan ke metode pembayaran asalmu lewat Midtrans. Booking terkait kami batalkan.</p>
        <p>Proses pengembalian dana mengikuti kebijakan bank/e-wallet kamu, biasanya 1–7 hari kerja.</p>
    @else
        <p>Maaf, permintaan refund kamu <strong>tidak bisa kami setujui</strong> untuk booking ini.
        Booking kamu tetap berlaku seperti semula. Kalau ada pertanyaan, balas email ini atau datang ke kasir.</p>
    @endif

    <table style="border-collapse:collapse;margin:16px 0">
        <tr><td style="padding:4px 12px 4px 0;color:#64748b">Unit</td><td><strong>{{ $unit->name }}</strong></td></tr>
        <tr><td style="padding:4px 12px 4px 0;color:#64748b">Jadwal</td>
            <td>{{ $booking->start_time->translatedFormat('l, d M Y') }} {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}</td></tr>
        <tr><td style="padding:4px 12px 4px 0;color:#64748b">Nominal</td>
            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td></tr>
        <tr><td style="padding:4px 12px 4px 0;color:#64748b">Metode</td><td>{{ strtoupper($payment->method) }}</td></tr>
    </table>

    <p style="color:#64748b;font-size:13px">Email otomatis dari Save Point PlayStation — savepointplaystation.my.id</p>
</div>
