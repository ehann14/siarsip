{{-- Jam perangkat dalam zona Asia/Jakarta. Kirim ['besar' => true] untuk tampilan di dashboard --}}
<div class="jam {{ ($besar ?? false) ? 'jam-besar' : '' }}">
    <svg class="jam-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    <span class="jam-isi">
        <span class="jam-waktu"><b class="jam-angka">--:--</b><span class="jam-detik">--</span><span class="jam-zona">WIB</span></span>
        <span class="jam-tanggal"></span>
    </span>
</div>
<style>
    .jam { display: inline-flex; align-items: center; gap: 10px; padding: 6px 14px 6px 10px; border-radius: 999px; background: #0b2367; color: #fff; text-align: left; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .jam-ikon { width: 28px; height: 28px; flex: none; color: #ffb81c; }
    .jam-isi { display: flex; flex-direction: column; line-height: 1.2; }
    .jam-waktu { display: flex; align-items: baseline; gap: 5px; }
    .jam-angka { font-size: 1.1rem; font-weight: 800; }
    .jam-detik { font-size: .75rem; font-weight: 700; color: #ffb81c; min-width: 2ch; }
    .jam-zona { font-size: .65rem; opacity: .7; }
    .jam-tanggal { font-size: .68rem; opacity: .8; }
    .jam-besar { display: flex; flex-direction: column; align-items: flex-end; gap: 0; padding: 0; background: none; text-align: right; }
    .jam-besar .jam-ikon { display: none; }
    .jam-besar .jam-isi { align-items: flex-end; }
    .jam-besar .jam-angka { font-size: clamp(2.75rem, 7vw, 4.5rem); line-height: 1; letter-spacing: -.02em; }
    .jam-besar .jam-detik { font-size: 1.5rem; }
    .jam-besar .jam-zona { font-size: .9rem; }
    .jam-besar .jam-tanggal { margin-top: 6px; font-size: .95rem; }
    @media (max-width: 639px) {
        .jam:not(.jam-besar) .jam-tanggal, .jam:not(.jam-besar) .jam-ikon, .jam:not(.jam-besar) .jam-detik { display: none; }
        .jam:not(.jam-besar) { padding: 8px 12px; }
        .jam-besar, .jam-besar .jam-isi { align-items: flex-start; }
    }
</style>
<script>
    (() => {
        const el = document.currentScript.parentElement.querySelector('.jam');
        const zona = { timeZone: 'Asia/Jakarta' };
        const jam = new Intl.DateTimeFormat('en-GB', { ...zona, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
        const tanggal = new Intl.DateTimeFormat('id-ID', { ...zona, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const perbarui = () => {
            const kini = new Date();
            const [j, m, d] = jam.format(kini).split(':');
            el.querySelector('.jam-angka').textContent = `${j}:${m}`;
            el.querySelector('.jam-detik').textContent = d;
            el.querySelector('.jam-tanggal').textContent = tanggal.format(kini);
            const salam = document.getElementById('salam');
            if (salam) salam.textContent = 'Selamat ' + (j < 11 ? 'pagi' : j < 15 ? 'siang' : j < 19 ? 'sore' : 'malam');
        };
        perbarui();
        setInterval(perbarui, 1000);
    })();
</script>