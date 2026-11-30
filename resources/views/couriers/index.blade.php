<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Kurir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Master Data Kurir</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola data kurir, level (1–5), pencarian, filter, dan pengurutan.</p>
            </div>
            <button
                type="button"
                onclick="openFormModal()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition cursor-pointer"
            >
                <span>+ Tambah Kurir</span>
            </button>
        </div>

        <!-- Toast Alert -->
        <div id="toast" class="hidden mb-4 rounded-lg border px-4 py-3 text-sm font-medium"></div>

        <!-- Filters & Controls -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Search -->
                <div class="md:col-span-5">
                    <label for="searchInput" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
                        Cari Kurir
                    </label>
                    <input
                        id="searchInput"
                        type="text"
                        placeholder="Contoh: budi agung atau KUR-000001..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>

                <!-- Sort -->
                <div class="md:col-span-4">
                    <label for="sortSelect" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
                        Urutkan Berdasarkan
                    </label>
                    <select
                        id="sortSelect"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                        <option value="name:asc">Nama Kurir (A – Z) [Default]</option>
                        <option value="name:desc">Nama Kurir (Z – A)</option>
                        <option value="registered_at:desc">Tanggal Didaftarkan (Terbaru)</option>
                        <option value="registered_at:asc">Tanggal Didaftarkan (Terlama)</option>
                    </select>
                </div>

                <!-- Per Page -->
                <div class="md:col-span-3">
                    <label for="perPageSelect" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">
                        Data per Halaman
                    </label>
                    <select
                        id="perPageSelect"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                        <option value="10">10</option>
                        <option value="15" selected>15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <!-- Level Filter -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-500 mr-1">Filter Level:</span>
                    @for ($lvl = 1; $lvl <= 5; $lvl++)
                        <label class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition select-none">
                            <input type="checkbox" value="{{ $lvl }}" class="level-checkbox rounded text-indigo-600 focus:ring-indigo-500">
                            <span>Level {{ $lvl }}</span>
                        </label>
                    @endfor
                </div>
                <button
                    type="button"
                    onclick="resetFilters()"
                    class="text-xs font-medium text-slate-500 hover:text-indigo-600 cursor-pointer"
                >
                    Reset Filter
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Kurir</th>
                            <th class="px-4 py-3">Kontak</th>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Kendaraan</th>
                            <th class="px-4 py-3">Area</th>
                            <th class="px-4 py-3">Tgl Daftar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="courierTableBody" class="divide-y divide-slate-100 bg-white">
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-400">Memuat data kurir...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div id="paginationBar" class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600">
                <div id="paginationInfo">-</div>
                <div id="paginationButtons" class="flex items-center gap-1"></div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-900">Detail Kurir</h2>
                <button type="button" onclick="closeModal('detailModal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <div id="detailContent" class="p-6 text-sm space-y-3"></div>
            <div class="border-t border-slate-200 bg-slate-50 px-6 py-3 flex justify-end">
                <button type="button" onclick="closeModal('detailModal')" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Create / Edit Modal -->
    <div id="formModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-xl max-w-xl w-full overflow-hidden my-8">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 id="formModalTitle" class="text-lg font-semibold text-slate-900">Tambah Kurir</h2>
                <button type="button" onclick="closeModal('formModal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <form id="courierForm" onsubmit="submitCourierForm(event)" class="p-6 space-y-4">
                <input type="hidden" id="courierId">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Kurir (Opsional)</label>
                        <input type="text" id="fieldCode" placeholder="Auto-generate jika kosong" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="code"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap *</label>
                        <input type="text" id="fieldName" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="name"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email *</label>
                        <input type="email" id="fieldEmail" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="email"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">No. Telepon *</label>
                        <input type="text" id="fieldPhone" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="phone"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Level (1–5) *</label>
                        <select id="fieldLevel" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="1">Level 1</option>
                            <option value="2">Level 2</option>
                            <option value="3">Level 3</option>
                            <option value="4">Level 4</option>
                            <option value="5">Level 5</option>
                        </select>
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="level"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Kendaraan *</label>
                        <select id="fieldVehicleType" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="motorcycle">Motorcycle</option>
                            <option value="car">Car</option>
                            <option value="van">Van</option>
                            <option value="bicycle">Bicycle</option>
                            <option value="pickup">Pickup</option>
                        </select>
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="vehicle_type"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Plat Nomor</label>
                        <input type="text" id="fieldLicensePlate" placeholder="Contoh: B 1234 ABC" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="license_plate"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Area Pengiriman</label>
                        <input type="text" id="fieldArea" placeholder="Contoh: Jakarta Selatan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="field-error text-xs text-red-600 mt-1 hidden" data-field="area"></p>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="fieldIsActive" checked class="rounded text-indigo-600 focus:ring-indigo-500">
                    <label for="fieldIsActive" class="text-sm text-slate-700">Kurir Aktif</label>
                </div>

                <div class="border-t border-slate-200 pt-4 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('formModal')" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" id="submitBtn" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API_BASE = '/api/couriers';
        let currentPage = 1;
        let searchTimer = null;

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('searchInput').addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    currentPage = 1;
                    fetchCouriers();
                }, 300);
            });

            document.getElementById('sortSelect').addEventListener('change', () => {
                currentPage = 1;
                fetchCouriers();
            });

            document.getElementById('perPageSelect').addEventListener('change', () => {
                currentPage = 1;
                fetchCouriers();
            });

            document.querySelectorAll('.level-checkbox').forEach(cb => {
                cb.addEventListener('change', () => {
                    currentPage = 1;
                    fetchCouriers();
                });
            });

            fetchCouriers();
        });

        function getSelectedLevels() {
            return Array.from(document.querySelectorAll('.level-checkbox:checked')).map(cb => cb.value);
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('sortSelect').value = 'name:asc';
            document.getElementById('perPageSelect').value = '15';
            document.querySelectorAll('.level-checkbox').forEach(cb => cb.checked = false);
            currentPage = 1;
            fetchCouriers();
        }

        async function fetchCouriers(page = currentPage) {
            currentPage = page;
            const search = document.getElementById('searchInput').value.trim();
            const [sort, direction] = document.getElementById('sortSelect').value.split(':');
            const perPage = document.getElementById('perPageSelect').value;
            const levels = getSelectedLevels();

            const params = new URLSearchParams({
                page: currentPage,
                per_page: perPage,
                sort,
                direction,
            });

            if (search) params.set('search', search);
            if (levels.length > 0) params.set('level', levels.join(','));

            try {
                const res = await fetch(`${API_BASE}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                renderTable(json.data || []);
                renderPagination(json.meta || {});
            } catch (err) {
                showToast('Gagal memuat data kurir.', 'error');
            }
        }

        function renderTable(couriers) {
            const tbody = document.getElementById('courierTableBody');
            if (couriers.length === 0) {
                tbody.innerHTML = `<tr><td colspan="9" class="px-4 py-10 text-center text-slate-400">Tidak ada data kurir yang cocok.</td></tr>`;
                return;
            }

            tbody.innerHTML = couriers.map(c => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3 font-mono text-xs font-semibold text-indigo-600 whitespace-nowrap">${escapeHtml(c.code)}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(c.name)}</td>
                    <td class="px-4 py-3 text-xs text-slate-600">
                        <div>${escapeHtml(c.email)}</div>
                        <div class="text-slate-400">${escapeHtml(c.phone)}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                            Level ${c.level}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600 capitalize">
                        <div>${escapeHtml(c.vehicle_type)}</div>
                        <div class="text-slate-400">${c.license_plate ? escapeHtml(c.license_plate) : '-'}</div>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">${c.area ? escapeHtml(c.area) : '-'}</td>
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">${formatDate(c.registered_at)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        ${c.is_active
                            ? '<span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Aktif</span>'
                            : '<span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">Nonaktif</span>'}
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                        <button onclick="showCourier(${c.id})" class="rounded px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 cursor-pointer">Detail</button>
                        <button onclick="editCourier(${c.id})" class="rounded px-2 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 cursor-pointer">Edit</button>
                        <button onclick="deleteCourier(${c.id}, '${escapeJs(c.name)}')" class="rounded px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        function renderPagination(meta) {
            const info = document.getElementById('paginationInfo');
            const buttons = document.getElementById('paginationButtons');

            if (!meta || meta.total === 0) {
                info.textContent = 'Menampilkan 0 data';
                buttons.innerHTML = '';
                return;
            }

            info.textContent = `Menampilkan ${meta.from ?? 0}–${meta.to ?? 0} dari ${meta.total} kurir`;

            let html = '';
            html += `<button ${meta.current_page <= 1 ? 'disabled' : ''} onclick="fetchCouriers(${meta.current_page - 1})" class="px-2.5 py-1 rounded border border-slate-300 bg-white disabled:opacity-40 cursor-pointer">Prev</button>`;

            for (let p = 1; p <= meta.last_page; p++) {
                const active = p === meta.current_page
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100';
                html += `<button onclick="fetchCouriers(${p})" class="px-2.5 py-1 rounded border ${active} cursor-pointer">${p}</button>`;
            }

            html += `<button ${meta.current_page >= meta.last_page ? 'disabled' : ''} onclick="fetchCouriers(${meta.current_page + 1})" class="px-2.5 py-1 rounded border border-slate-300 bg-white disabled:opacity-40 cursor-pointer">Next</button>`;
            buttons.innerHTML = html;
        }

        async function showCourier(id) {
            const res = await fetch(`${API_BASE}/${id}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return showToast('Gagal mengambil detail kurir.', 'error');
            const { data: c } = await res.json();

            document.getElementById('detailContent').innerHTML = `
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">ID</span><span class="col-span-2 font-medium">${c.id}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Kode</span><span class="col-span-2 font-mono font-semibold text-indigo-600">${escapeHtml(c.code)}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Nama</span><span class="col-span-2 font-medium">${escapeHtml(c.name)}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Email</span><span class="col-span-2">${escapeHtml(c.email)}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Telepon</span><span class="col-span-2">${escapeHtml(c.phone)}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Level</span><span class="col-span-2">Level ${c.level}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Kendaraan</span><span class="col-span-2 capitalize">${escapeHtml(c.vehicle_type)} (${c.license_plate ? escapeHtml(c.license_plate) : '-'})</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Area</span><span class="col-span-2">${c.area ? escapeHtml(c.area) : '-'}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1 border-b border-slate-100"><span class="text-slate-500">Status</span><span class="col-span-2">${c.is_active ? 'Aktif' : 'Nonaktif'}</span></div>
                <div class="grid grid-cols-3 gap-2 py-1"><span class="text-slate-500">Tgl Didaftarkan</span><span class="col-span-2">${formatDate(c.registered_at)}</span></div>
            `;
            openModal('detailModal');
        }

        function openFormModal() {
            clearFormErrors();
            document.getElementById('courierForm').reset();
            document.getElementById('courierId').value = '';
            document.getElementById('fieldIsActive').checked = true;
            document.getElementById('formModalTitle').textContent = 'Tambah Kurir';
            openModal('formModal');
        }

        async function editCourier(id) {
            clearFormErrors();
            const res = await fetch(`${API_BASE}/${id}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return showToast('Gagal memuat data kurir.', 'error');
            const { data: c } = await res.json();

            document.getElementById('courierId').value = c.id;
            document.getElementById('fieldCode').value = c.code || '';
            document.getElementById('fieldName').value = c.name || '';
            document.getElementById('fieldEmail').value = c.email || '';
            document.getElementById('fieldPhone').value = c.phone || '';
            document.getElementById('fieldLevel').value = c.level;
            document.getElementById('fieldVehicleType').value = c.vehicle_type;
            document.getElementById('fieldLicensePlate').value = c.license_plate || '';
            document.getElementById('fieldArea').value = c.area || '';
            document.getElementById('fieldIsActive').checked = Boolean(c.is_active);
            document.getElementById('formModalTitle').textContent = 'Edit Kurir';
            openModal('formModal');
        }

        async function submitCourierForm(e) {
            e.preventDefault();
            clearFormErrors();

            const id = document.getElementById('courierId').value;
            const isEdit = Boolean(id);

            const payload = {
                code: document.getElementById('fieldCode').value.trim() || null,
                name: document.getElementById('fieldName').value.trim(),
                email: document.getElementById('fieldEmail').value.trim(),
                phone: document.getElementById('fieldPhone').value.trim(),
                level: Number(document.getElementById('fieldLevel').value),
                vehicle_type: document.getElementById('fieldVehicleType').value,
                license_plate: document.getElementById('fieldLicensePlate').value.trim() || null,
                area: document.getElementById('fieldArea').value.trim() || null,
                is_active: document.getElementById('fieldIsActive').checked,
            };

            const res = await fetch(isEdit ? `${API_BASE}/${id}` : API_BASE, {
                method: isEdit ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });

            const json = await res.json();

            if (res.status === 422 && json.errors) {
                Object.entries(json.errors).forEach(([field, messages]) => {
                    const el = document.querySelector(`.field-error[data-field="${field}"]`);
                    if (el) {
                        el.textContent = messages[0];
                        el.classList.remove('hidden');
                    }
                });
                return;
            }

            if (!res.ok) {
                return showToast(json.message || 'Terjadi kesalahan saat menyimpan.', 'error');
            }

            closeModal('formModal');
            showToast(isEdit ? 'Data kurir berhasil diperbarui.' : 'Kurir baru berhasil ditambahkan.', 'success');
            fetchCouriers(isEdit ? currentPage : 1);
        }

        async function deleteCourier(id, name) {
            if (!confirm(`Yakin ingin menghapus kurir "${name}"?`)) return;

            const res = await fetch(`${API_BASE}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' },
            });

            if (!res.ok) return showToast('Gagal menghapus kurir.', 'error');

            showToast(`Kurir "${name}" berhasil dihapus.`, 'success');
            fetchCouriers(currentPage);
        }

        function clearFormErrors() {
            document.querySelectorAll('.field-error').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
        }

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = type === 'success'
                ? 'mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800'
                : 'mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800';
            setTimeout(() => toast.classList.add('hidden'), 4000);
        }

        function formatDate(iso) {
            if (!iso) return '-';
            return new Date(iso).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            });
        }

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        function escapeJs(str) {
            return String(str ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        }
    </script>
</body>
</html>
