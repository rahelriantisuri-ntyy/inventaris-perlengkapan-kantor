(function () {
    'use strict';

    const button = document.querySelector('[data-api-load]');
    const table = document.querySelector('[data-items-table]');
    const body = document.querySelector('[data-items-body]');
    const status = document.querySelector('[data-api-status]');
    const filters = document.querySelector('.filters');
    const pagination = document.querySelector('[data-items-pagination]');

    if (!button || !table || !body || !status || !filters) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfToken ? csrfToken.content : '';
    const formatter = new Intl.NumberFormat('id-ID');

    function setStatus(message, isError) {
        status.textContent = message;
        status.classList.toggle('is-error', Boolean(isError));
    }

    function createCell(text, className) {
        const cell = document.createElement('td');
        cell.textContent = text;

        if (className) {
            cell.className = className;
        }

        return cell;
    }

    function createItemRow(item) {
        const row = document.createElement('tr');
        const showUrl = table.dataset.showBase + '/' + encodeURIComponent(item.id);
        const nameCell = document.createElement('td');
        const link = document.createElement('a');
        const code = document.createElement('span');

        link.href = showUrl;
        link.textContent = item.name;
        code.className = 'muted';
        code.textContent = item.code;
        nameCell.append(link, document.createElement('br'), code);
        row.append(nameCell);

        const category = item.category ? item.category.name : '-';
        const location = item.location ? item.location.name : '-';
        row.append(createCell(category));
        row.append(createCell(location));

        const stockCell = document.createElement('td');
        const stockBadge = document.createElement('span');
        stockBadge.className = 'badge ' + (item.is_low_stock ? 'badge-danger' : 'badge-success');
        stockBadge.textContent = item.stock + ' ' + item.unit;
        stockCell.append(stockBadge);
        row.append(stockCell);

        row.append(createCell(item.min_stock + ' ' + item.unit));
        row.append(createCell('Rp ' + formatter.format(Number(item.price)), 'money'));
        row.append(createCell(item.is_active ? 'Aktif' : 'Nonaktif'));

        const actionCell = document.createElement('td');
        const actions = document.createElement('div');
        const detail = document.createElement('a');

        actions.className = 'actions';
        detail.href = showUrl;
        detail.className = 'btn btn-secondary btn-sm';
        detail.textContent = 'Detail';
        actions.append(detail);

        if (table.dataset.isAdmin === '1') {
            const edit = document.createElement('a');
            edit.href = showUrl + '/edit';
            edit.className = 'btn btn-secondary btn-sm';
            edit.textContent = 'Ubah';
            actions.append(edit);
        }

        actionCell.append(actions);
        row.append(actionCell);

        return row;
    }

    function renderItems(items, meta) {
        body.replaceChildren();

        if (items.length === 0) {
            const row = document.createElement('tr');
            const cell = createCell('Tidak ada barang yang sesuai filter.', 'empty-state');
            cell.colSpan = 8;
            row.append(cell);
            body.append(row);
        } else {
            items.forEach(function (item) {
                body.append(createItemRow(item));
            });
        }

        if (pagination) {
            pagination.hidden = true;
        }

        const total = meta && typeof meta.total === 'number' ? meta.total : items.length;
        setStatus('Data API dimuat: menampilkan ' + items.length + ' dari ' + total + ' barang.', false);
    }

    async function loadItems() {
        const params = new URLSearchParams(new FormData(filters));
        const url = table.dataset.apiUrl + '?' + params.toString();

        button.disabled = true;
        button.textContent = 'Memuat...';
        setStatus('Memuat data dari API...', false);

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                }
            });
            const payload = await response.json().catch(function () {
                return {};
            });

            if (!response.ok) {
                throw new Error(payload.message || 'Permintaan API gagal.');
            }

            renderItems(payload.data || [], payload.meta || {});
        } catch (error) {
            setStatus('Gagal memuat data API: ' + error.message, true);
        } finally {
            button.disabled = false;
            button.textContent = 'Muat via API';
        }
    }

    button.addEventListener('click', loadItems);
})();
