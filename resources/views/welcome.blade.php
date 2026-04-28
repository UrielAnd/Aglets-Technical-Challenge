<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aglets – Produtos</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f5f5f5; color: #222; }

        header { background: #1a1a2e; color: #fff; padding: 1rem 2rem; }
        header h1 { font-size: 1.4rem; font-weight: 600; }

        main { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }

        /* Filtros */
        .filters { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .filters input { flex: 1; min-width: 120px; padding: .5rem .75rem; border: 1px solid #ccc; border-radius: 6px; font-size: .9rem; }
        .filters button { padding: .5rem 1rem; background: #1a1a2e; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .9rem; }
        .filters button:hover { background: #16213e; }

        /* Botão novo produto */
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 1rem; }
        .btn-primary { padding: .5rem 1.2rem; background: #0f3460; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .9rem; }
        .btn-primary:hover { background: #0d2b52; }

        /* Tabela */
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        th, td { padding: .75rem 1rem; text-align: left; font-size: .9rem; }
        th { background: #1a1a2e; color: #fff; font-weight: 500; }
        tr:not(:last-child) td { border-bottom: 1px solid #eee; }
        tr:hover td { background: #fafafa; }

        .btn-edit   { padding: .35rem .7rem; background: #e2a000; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: .8rem; }
        .btn-delete { padding: .35rem .7rem; background: #c0392b; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: .8rem; margin-left: .3rem; }
        .btn-edit:hover   { background: #c48f00; }
        .btn-delete:hover { background: #a93226; }

        /* Paginação */
        .pagination { display: flex; gap: .5rem; justify-content: center; margin-top: 1.5rem; flex-wrap: wrap; }
        .pagination button { padding: .4rem .8rem; border: 1px solid #ccc; background: #fff; border-radius: 5px; cursor: pointer; font-size: .85rem; }
        .pagination button.active { background: #1a1a2e; color: #fff; border-color: #1a1a2e; }
        .pagination button:disabled { opacity: .4; cursor: default; }

        /* Modal */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 10; align-items: center; justify-content: center; }
        .overlay.open { display: flex; }
        .modal { background: #fff; border-radius: 10px; padding: 2rem; width: 100%; max-width: 440px; box-shadow: 0 4px 24px rgba(0,0,0,.18); }
        .modal h2 { margin-bottom: 1.2rem; font-size: 1.1rem; color: #1a1a2e; }
        .modal label { display: block; margin-bottom: .9rem; font-size: .88rem; color: #444; }
        .modal input, .modal textarea { width: 100%; margin-top: .25rem; padding: .5rem .7rem; border: 1px solid #ccc; border-radius: 6px; font-size: .9rem; }
        .modal textarea { resize: vertical; min-height: 70px; }
        .modal-actions { display: flex; gap: .6rem; justify-content: flex-end; margin-top: 1.2rem; }
        .btn-cancel { padding: .45rem 1rem; background: #eee; border: none; border-radius: 6px; cursor: pointer; font-size: .88rem; }
        .btn-save   { padding: .45rem 1rem; background: #0f3460; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .88rem; }
        .msg { padding: .5rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: .88rem; display: none; }
        .msg.success { background: #d4edda; color: #155724; display: block; }
        .msg.error   { background: #f8d7da; color: #721c24; display: block; }
        .empty { text-align: center; color: #999; padding: 2rem; }
    </style>
</head>
<body>

<header>
    <h1>Aglets – Gerenciamento de Produtos</h1>
</header>

<main>
    <div id="msg" class="msg"></div>

    <div class="filters">
        <input id="f-name"      type="text"   placeholder="Nome">
        <input id="f-min-price" type="number" placeholder="Preço mín." step="0.01" min="0">
        <input id="f-max-price" type="number" placeholder="Preço máx." step="0.01" min="0">
        <input id="f-min-stock" type="number" placeholder="Estoque mín." min="0">
        <input id="f-max-stock" type="number" placeholder="Estoque máx." min="0">
        <button onclick="loadProducts(1)">Filtrar</button>
        <button onclick="clearFilters()">Limpar</button>
    </div>

    <div class="toolbar">
        <button class="btn-primary" onclick="openModal()">+ Novo Produto</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço (R$)</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="tbody"></tbody>
    </table>

    <div class="pagination" id="pagination"></div>
</main>

<!-- Modal -->
<div class="overlay" id="overlay">
    <div class="modal">
        <h2 id="modal-title">Novo Produto</h2>
        <input type="hidden" id="product-id">
        <label>Nome *
            <input type="text" id="f-product-name">
        </label>
        <label>Descrição
            <textarea id="f-product-desc"></textarea>
        </label>
        <label>Preço (R$) *
            <input type="number" id="f-product-price" step="0.01" min="0">
        </label>
        <label>Estoque *
            <input type="number" id="f-product-stock" min="0">
        </label>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
            <button class="btn-save"   onclick="saveProduct()">Salvar</button>
        </div>
    </div>
</div>

<script>
const API = '/api/products';

async function req(url, method = 'GET', body = null) {
    const opts = { method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' } };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(url, opts);
    return { ok: res.ok, status: res.status, data: await res.json() };
}

function showMsg(text, type = 'success') {
    const el = document.getElementById('msg');
    el.textContent = text;
    el.className = 'msg ' + type;
    setTimeout(() => el.className = 'msg', 3500);
}

async function loadProducts(page = 1) {
    const name     = document.getElementById('f-name').value;
    const minPrice = document.getElementById('f-min-price').value;
    const maxPrice = document.getElementById('f-max-price').value;
    const minStock = document.getElementById('f-min-stock').value;
    const maxStock = document.getElementById('f-max-stock').value;

    const params = new URLSearchParams({ page });
    if (name)     params.append('name', name);
    if (minPrice) params.append('min_price', minPrice);
    if (maxPrice) params.append('max_price', maxPrice);
    if (minStock) params.append('min_stock', minStock);
    if (maxStock) params.append('max_stock', maxStock);

    const { ok, data } = await req(`${API}?${params}`);
    if (!ok) return showMsg('Erro ao carregar produtos.', 'error');

    renderTable(data.data);
    renderPagination(data.meta, data.links);
}

function renderTable(products) {
    const tbody = document.getElementById('tbody');
    if (!products.length) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty">Nenhum produto encontrado.</td></tr>';
        return;
    }
    tbody.innerHTML = products.map(p => `
        <tr>
            <td>${p.id}</td>
            <td>${p.name}</td>
            <td>${p.description ?? '–'}</td>
            <td>${p.price.toFixed(2)}</td>
            <td>${p.stock}</td>
            <td>
                <button class="btn-edit"   onclick="editProduct(${p.id})">Editar</button>
                <button class="btn-delete" onclick="deleteProduct(${p.id})">Excluir</button>
            </td>
        </tr>
    `).join('');
}

function renderPagination(meta, links) {
    const el = document.getElementById('pagination');
    if (!meta || meta.last_page <= 1) { el.innerHTML = ''; return; }

    let html = `<button ${!links.prev ? 'disabled' : ''} onclick="loadProducts(${meta.current_page - 1})">‹</button>`;
    for (let i = 1; i <= meta.last_page; i++) {
        html += `<button class="${i === meta.current_page ? 'active' : ''}" onclick="loadProducts(${i})">${i}</button>`;
    }
    html += `<button ${!links.next ? 'disabled' : ''} onclick="loadProducts(${meta.current_page + 1})">›</button>`;
    el.innerHTML = html;
}

function clearFilters() {
    ['f-name','f-min-price','f-max-price','f-min-stock','f-max-stock'].forEach(id => document.getElementById(id).value = '');
    loadProducts(1);
}

function openModal(id = null) {
    document.getElementById('product-id').value   = id ?? '';
    document.getElementById('f-product-name').value  = '';
    document.getElementById('f-product-desc').value  = '';
    document.getElementById('f-product-price').value = '';
    document.getElementById('f-product-stock').value = '';
    document.getElementById('modal-title').textContent = id ? 'Editar Produto' : 'Novo Produto';
    document.getElementById('overlay').classList.add('open');
}

function closeModal() {
    document.getElementById('overlay').classList.remove('open');
}

async function editProduct(id) {
    const { ok, data } = await req(`${API}/${id}`);
    if (!ok) return showMsg('Erro ao carregar produto.', 'error');
    const p = data.data;
    document.getElementById('product-id').value       = p.id;
    document.getElementById('f-product-name').value   = p.name;
    document.getElementById('f-product-desc').value   = p.description ?? '';
    document.getElementById('f-product-price').value  = p.price;
    document.getElementById('f-product-stock').value  = p.stock;
    document.getElementById('modal-title').textContent = 'Editar Produto';
    document.getElementById('overlay').classList.add('open');
}

async function saveProduct() {
    const id    = document.getElementById('product-id').value;
    const body  = {
        name:        document.getElementById('f-product-name').value,
        description: document.getElementById('f-product-desc').value || null,
        price:       parseFloat(document.getElementById('f-product-price').value),
        stock:       parseInt(document.getElementById('f-product-stock').value),
    };

    const url    = id ? `${API}/${id}` : API;
    const method = id ? 'PUT' : 'POST';
    const { ok, data } = await req(url, method, body);

    if (!ok) {
        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : 'Erro ao salvar.';
        return showMsg(errors, 'error');
    }

    closeModal();
    showMsg(id ? 'Produto atualizado!' : 'Produto criado!');
    loadProducts(1);
}

async function deleteProduct(id) {
    if (!confirm('Excluir este produto?')) return;
    const { ok } = await req(`${API}/${id}`, 'DELETE');
    if (!ok) return showMsg('Erro ao excluir produto.', 'error');
    showMsg('Produto excluído.');
    loadProducts(1);
}

loadProducts();
</script>
</body>
</html>
