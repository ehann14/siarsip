import { jsPDF } from 'jspdf';
import { olah } from './scan-filter';

const $ = (id) => document.getElementById(id);
const video = $('video'), canvas = $('canvas'), ctx = canvas.getContext('2d');
const pages = [];
let stream, facing = 'environment', active = -1, area = null, start = null, saved = false;

// Hasil olahan disimpan agar tidak dihitung ulang setiap menggambar
const cache = new WeakMap();
function hasil(page) {
    const mode = $('mode').value;
    let simpan = cache.get(page);
    if (simpan?.mode !== mode) cache.set(page, (simpan = { mode, canvas: olah(page, mode) }));
    return simpan.canvas;
}

const status = (text) => ($('cam-status').textContent = text);

async function openCamera() {
    if (!navigator.mediaDevices?.getUserMedia) {
        return status('Kamera langsung butuh HTTPS. Gunakan tombol "Foto/gambar dari perangkat".');
    }
    stream?.getTracks().forEach((t) => t.stop());
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: facing, width: { ideal: 1920 }, height: { ideal: 1080 } } });
        video.srcObject = stream;
        video.classList.remove('hidden');
        $('shot').disabled = $('switch').disabled = false;
        status('Kamera aktif.');
    } catch {
        $('shot').disabled = true;
        status('Kamera tidak bisa dibuka (izin ditolak atau tidak ada). Gunakan foto dari perangkat.');
    }
}

// Salin sumber gambar ke canvas baru, sisi terpanjang maksimal 1600 px
function copy(src, w, h) {
    const scale = Math.min(1, 1600 / Math.max(w, h));
    const c = document.createElement('canvas');
    c.width = Math.round(w * scale);
    c.height = Math.round(h * scale);
    c.getContext('2d').drawImage(src, 0, 0, c.width, c.height);
    return c;
}

function draw() {
    $('editor').classList.toggle('hidden', active < 0);
    if (active < 0) return;
    const page = pages[active];
    canvas.width = page.width;
    canvas.height = page.height;
    ctx.drawImage(hasil(page), 0, 0);
    if (area) {
        ctx.strokeStyle = '#3B82F6';
        ctx.lineWidth = Math.max(3, page.width / 200);
        ctx.strokeRect(area.x, area.y, area.w, area.h);
    }
}

function button(text, label, action, disabled = false) {
    const b = Object.assign(document.createElement('button'), { type: 'button', textContent: text, disabled, className: 'px-2 disabled:opacity-30' });
    b.setAttribute('aria-label', label);
    b.onclick = action;
    return b;
}

function select(i) {
    active = i;
    area = null;
    draw();
    list();
}

function move(i, step) {
    [pages[i], pages[i + step]] = [pages[i + step], pages[i]];
    select(i + step);
}

function list() {
    $('pages').replaceChildren(...pages.map((page, i) => {
        const li = document.createElement('li');
        li.className = `border p-1 text-center text-sm ${i === active ? 'border-[#1E40AF]' : 'border-[#E2E8F0]'}`;
        const img = Object.assign(new Image(), { src: hasil(page).toDataURL('image/jpeg', 0.4), alt: `Halaman ${i + 1}` });
        img.onclick = () => select(i);
        li.append(img, `Hal. ${i + 1} `,
            button('↑', 'Naikkan', () => move(i, -1), i === 0),
            button('↓', 'Turunkan', () => move(i, 1), i === pages.length - 1),
            button('✕', 'Hapus halaman', () => { pages.splice(i, 1); select(Math.min(i, pages.length - 1)); }));
        return li;
    }));
}

const add = (c) => { pages.push(c); select(pages.length - 1); };

$('open').onclick = openCamera;
$('switch').onclick = () => { facing = facing === 'environment' ? 'user' : 'environment'; openCamera(); };
$('shot').onclick = () => video.videoWidth && add(copy(video, video.videoWidth, video.videoHeight));
$('pick').onchange = async (e) => {
    for (const file of e.target.files) {
        try {
            const img = await createImageBitmap(file, { imageOrientation: 'from-image' });
            add(copy(img, img.width, img.height));
        } catch {
            status(`File ${file.name} bukan gambar yang bisa dibaca.`);
        }
    }
    e.target.value = '';
};

$('mode').onchange = () => { draw(); list(); };

const point = (e) => {
    const r = canvas.getBoundingClientRect();
    const clamp = (v, max) => Math.min(max, Math.max(0, v));
    return { x: clamp((e.clientX - r.left) * canvas.width / r.width, canvas.width), y: clamp((e.clientY - r.top) * canvas.height / r.height, canvas.height) };
};
canvas.onpointerdown = (e) => { start = point(e); canvas.setPointerCapture(e.pointerId); };
canvas.onpointermove = (e) => {
    if (!start) return;
    const p = point(e);
    area = { x: Math.min(start.x, p.x), y: Math.min(start.y, p.y), w: Math.abs(p.x - start.x), h: Math.abs(p.y - start.y) };
    draw();
};
canvas.onpointerup = canvas.onpointercancel = () => (start = null);

$('crop').onclick = () => {
    if (!area || area.w < 50 || area.h < 50) return status('Tandai area potong yang lebih besar.');
    const c = document.createElement('canvas');
    c.width = area.w;
    c.height = area.h;
    c.getContext('2d').drawImage(pages[active], area.x, area.y, area.w, area.h, 0, 0, c.width, c.height);
    pages[active] = c;
    select(active);
};
$('rotate').onclick = () => {
    const old = pages[active];
    const c = document.createElement('canvas');
    c.width = old.height;
    c.height = old.width;
    const g = c.getContext('2d');
    g.translate(c.width, 0);
    g.rotate(Math.PI / 2);
    g.drawImage(old, 0, 0);
    pages[active] = c;
    select(active);
};

function makePdf() {
    let pdf;
    for (const page of pages) {
        const size = [page.width, page.height];
        const orientation = page.width > page.height ? 'l' : 'p';
        if (pdf) pdf.addPage(size, orientation);
        else pdf = new jsPDF({ unit: 'px', format: size, orientation, hotfixes: ['px_scaling'] });
        pdf.addImage(hasil(page).toDataURL('image/jpeg', 0.75), 'JPEG', 0, 0, page.width, page.height);
    }
    return pdf.output('blob');
}

$('scan-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target, submit = e.submitter, error = $('scan-error');
    const fail = (text) => { error.textContent = text; if (submit) submit.disabled = false; };
    if (!pages.length) return fail('Ambil minimal satu halaman dahulu.');

    const pdf = makePdf();
    if (pdf.size > 10 * 1024 * 1024) return fail('PDF lebih dari 10 MB. Kurangi jumlah halaman.');
    const data = new FormData(form);
    data.set('file', pdf, 'scan.pdf');
    error.textContent = 'Menyimpan...';
    if (submit) submit.disabled = true;

    try {
        const res = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
        const body = await res.json();
        if (!res.ok) return fail(res.status === 419 ? 'Sesi habis. Masuk lagi di tab baru, lalu muat ulang.' : Object.values(body.errors ?? {}).flat().join(' ') || 'Gagal menyimpan.');
        saved = true;
        window.location = body.url;
    } catch {
        fail('Gagal terhubung ke server. Hasil scan masih ada, coba simpan lagi.');
    }
});

window.addEventListener('beforeunload', (e) => { if (pages.length && !saved) e.preventDefault(); });