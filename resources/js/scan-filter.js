const jepit = (v) => (v < 0 ? 0 : v > 255 ? 255 : v);

// Perkiraan warna kertas per area, agar bayangan tidak ikut jadi hitam
function latar(src) {
    const kecil = document.createElement('canvas');
    kecil.width = Math.max(1, Math.round(src.width / 16));
    kecil.height = Math.max(1, Math.round(src.height / 16));
    const g = kecil.getContext('2d', { willReadFrequently: true });
    g.drawImage(src, 0, 0, kecil.width, kecil.height);
    const { width: w, height: h } = kecil;
    const data = g.getImageData(0, 0, w, h);
    const asal = data.data.slice();
    // Ambil titik paling terang di sekitar supaya tulisan tidak dihitung sebagai latar
    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            let terang = 0;
            for (let j = Math.max(0, y - 2); j <= Math.min(h - 1, y + 2); j++) {
                for (let i = Math.max(0, x - 2); i <= Math.min(w - 1, x + 2); i++) {
                    const p = (j * w + i) * 4;
                    terang = Math.max(terang, 0.299 * asal[p] + 0.587 * asal[p + 1] + 0.114 * asal[p + 2]);
                }
            }
            data.data.fill(terang, (y * w + x) * 4, (y * w + x) * 4 + 3);
        }
    }
    g.putImageData(data, 0, 0);

    const besar = document.createElement('canvas');
    besar.width = src.width;
    besar.height = src.height;
    const b = besar.getContext('2d', { willReadFrequently: true });
    b.drawImage(kecil, 0, 0, src.width, src.height);
    return b.getImageData(0, 0, src.width, src.height).data;
}

// Mode: asli, tajam, abu, hitam-putih. Gambar sumber tidak diubah.
export function olah(src, mode) {
    if (mode === 'asli') return src;

    const c = document.createElement('canvas');
    c.width = src.width;
    c.height = src.height;
    const g = c.getContext('2d', { willReadFrequently: true });
    g.drawImage(src, 0, 0);
    const data = g.getImageData(0, 0, c.width, c.height);
    const d = data.data;

    if (mode === 'tajam') {
        const asal = d.slice();
        const baris = c.width * 4;
        for (let y = 1; y < c.height - 1; y++) {
            for (let x = 1; x < c.width - 1; x++) {
                const p = y * baris + x * 4;
                for (let k = p; k < p + 3; k++) {
                    d[k] = jepit(3 * asal[k] - 0.5 * (asal[k - 4] + asal[k + 4] + asal[k - baris] + asal[k + baris]));
                }
            }
        }
    } else {
        const kertas = mode === 'hitam-putih' ? latar(src) : null;
        for (let p = 0; p < d.length; p += 4) {
            let v = 0.299 * d[p] + 0.587 * d[p + 1] + 0.114 * d[p + 2];
            // Tepi huruf tetap halus, kertas jadi putih bersih
            if (kertas) v = jepit(((v / Math.max(1, kertas[p])) * 255 - 140) * 2.8);
            d[p] = d[p + 1] = d[p + 2] = v;
        }
    }

    g.putImageData(data, 0, 0);
    return c;
}