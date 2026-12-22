// Daftar artikel: Fetch API, pencarian (debounce), dan pagination.
const keywordInput = document.getElementById('keyword');
const perPageSelect = document.getElementById('per-page');
const sortSelect = document.getElementById('sort');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');
const { base, csrf } = listContainer.dataset;

let debounceTimer = null;
let controller = null;

// Membuat elemen; teks selalu lewat textContent sehingga aman dari XSS.
function el(tag, props = {}, ...children) {
    const node = Object.assign(document.createElement(tag), props);
    node.append(...children);
    return node;
}

async function loadArticles(page = 1) {
    // Batalkan request lama agar respons yang terlambat tidak menimpa yang baru.
    controller?.abort();
    controller = new AbortController();
    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
        q: keywordInput.value.trim(),
        page: String(page),
        per_page: perPageSelect.value,
        sort: sortSelect.value,
    });

    try {
        const response = await fetch(`${base}/api/artikel-list.php?${params}`, {
            signal: controller.signal,
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const result = await response.json();
        if (!result.success) throw new Error(result.message || 'Permintaan gagal');

        renderArticles(result.data, result.can_manage);
        renderPagination(result.pagination);
        statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (error.name === 'AbortError') return;
        listContainer.textContent = 'Data gagal dimuat.';
        paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

function actionCell(item, canManage) {
    const edit = el('a', { href: `${base}/artikel/ubah?id=${Number(item.id)}`, textContent: 'Ubah' });
    const form = el('form', { method: 'post', action: `${base}/artikel/hapus`, className: 'inline' },
        el('input', { type: 'hidden', name: 'id', value: item.id }),
        el('input', { type: 'hidden', name: 'csrf', value: csrf }),
        el('button', { type: 'submit', className: 'danger', textContent: 'Hapus' }));
    form.addEventListener('submit', (event) => {
        if (!confirm(`Hapus artikel "${item.judul}"?`)) event.preventDefault();
    });
    return el('td', {}, edit, ' ', form);
}

function renderArticles(items, canManage) {
    listContainer.replaceChildren();
    if (items.length === 0) {
        listContainer.textContent = 'Data tidak ditemukan.';
        return;
    }
    const headers = ['ID', 'Judul', 'Isi', 'Tanggal'];
    if (canManage && csrf) headers.push('Aksi');
    const head = el('tr', {}, ...headers.map((text) => el('th', { textContent: text })));

    const rows = items.map((item) => {
        const row = el('tr', {},
            el('td', { textContent: item.id }),
            el('td', { textContent: item.judul }),
            el('td', { textContent: item.isi, className: 'isi' }),
            el('td', { textContent: item.tanggal }));
        if (canManage && csrf) row.append(actionCell(item, canManage));
        return row;
    });
    listContainer.append(el('table', {}, head, ...rows));
}

function pageButton(label, page, { disabled = false, current = false } = {}) {
    const button = el('button', { type: 'button', textContent: label, disabled });
    if (current) button.setAttribute('aria-current', 'page');
    button.addEventListener('click', () => loadArticles(page));
    return button;
}

function renderPagination({ current_page: now, total_pages: last }) {
    paginationContainer.replaceChildren();
    if (last <= 1) return;

    paginationContainer.append(pageButton('Sebelumnya', now - 1, { disabled: now <= 1 }));

    // Tampilkan halaman pertama, terakhir, dan sekitar halaman aktif.
    let previous = 0;
    for (let i = 1; i <= last; i++) {
        if (i !== 1 && i !== last && Math.abs(i - now) > 2) continue;
        if (i - previous > 1) paginationContainer.append(el('span', { textContent: '…' }));
        paginationContainer.append(pageButton(String(i), i, { current: i === now }));
        previous = i;
    }

    paginationContainer.append(
        pageButton('Berikutnya', now + 1, { disabled: now >= last }),
        el('span', { textContent: `Halaman ${now} dari ${last}` }));
}

keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadArticles(1), 350);
});
perPageSelect.addEventListener('change', () => loadArticles(1));
sortSelect.addEventListener('change', () => loadArticles(1));

loadArticles(1);
