<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BookSales — Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f7f7f4;
            --white: #fff;
            --ink: #292923;
            --muted: #85847c;
            --line: #e8e6df;
            --accent: #806044;
            --soft: #eee9e1;
            --green: #55785e;
            --red: #a64f48;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        .topbar {
            height: 70px;
            background: var(--white);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--accent);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-label {
            color: var(--muted);
            font-size: 12px;
        }

        .logout {
            background: transparent;
            border: 1px solid var(--line);
            padding: 9px 15px;
            cursor: pointer;
            color: var(--ink);
            font-family: inherit;
        }

        .logout:hover {
            background: var(--ink);
            color: white;
        }

        .container {
            max-width: 1180px;
            margin: 38px auto;
            padding: 0 25px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--accent);
            font-size: 10px;
            letter-spacing: 1.8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .page-heading h1 {
            font-size: 29px;
            margin: 9px 0 6px;
            letter-spacing: -1px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--line);
            padding: 21px 23px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin-top: 9px;
        }

        .panel {
            background: white;
            border: 1px solid var(--line);
            margin-bottom: 25px;
        }

        .panel-heading {
            padding: 20px 23px;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-heading h2 {
            font-size: 16px;
        }

        .panel-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        .panel-body {
            padding: 23px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 12px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #deddd6;
            background: #fff;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: var(--accent);
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        .form-actions {
            margin-top: 19px;
            display: flex;
            gap: 9px;
        }

        button {
            font-family: inherit;
        }

        .btn {
            border: 1px solid transparent;
            padding: 10px 17px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-primary {
            background: var(--ink);
            color: white;
        }

        .btn-primary:hover {
            background: var(--accent);
        }

        .btn-secondary {
            background: white;
            border-color: var(--line);
            color: var(--ink);
        }

        .btn-edit {
            background: #eee7dc;
            color: #73583e;
        }

        .btn-delete {
            background: #f5e8e6;
            color: var(--red);
        }

        .message {
            padding: 11px 13px;
            margin-bottom: 15px;
            color: var(--green);
            background: #edf3ed;
            font-size: 12px;
        }

        .message:empty {
            display: none;
        }

        .message.error {
            background: #f8e9e7;
            color: var(--red);
        }

        .table-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .table-tools input {
            max-width: 260px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        th {
            text-align: left;
            background: #f8f7f3;
            color: #77766e;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 13px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid var(--line);
            font-size: 12px;
        }

        tbody tr:hover {
            background: #fbfaf7;
        }

        .book-title {
            font-weight: 700;
            color: var(--ink);
        }

        .book-author {
            color: var(--muted);
            margin-top: 4px;
        }

        .stock-badge {
            display: inline-block;
            padding: 5px 9px;
            background: #edf2ec;
            color: var(--green);
            font-size: 11px;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .actions button {
            padding: 7px 10px;
            border: none;
            cursor: pointer;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 35px;
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 25px;
            border-top: 1px solid var(--line);
        }

        @media(max-width: 650px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .admin-label {
                display: none;
            }

            .panel-body {
                padding: 15px;
            }

            .table-tools {
                align-items: stretch;
                flex-direction: column;
            }

            .table-tools input {
                max-width: none;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">book<span>sales.</span></div>

    <div class="admin-info">
        <span class="admin-label">Administrator</span>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout" type="submit">Sign out</button>
        </form>
    </div>
</header>

<main class="container">

    <section class="page-heading">
        <span class="eyebrow">Management workspace</span>
        <h1>Book Management</h1>
        <p>Kelola katalog dan persediaan buku BookSales.</p>
    </section>

    <section class="stats">
        <div class="stat-card">
            <p>Total Buku</p>
            <h2 id="totalBooks">—</h2>
        </div>

        <div class="stat-card">
            <p>Total Stok</p>
            <h2 id="totalStock">—</h2>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2 id="formTitle">Tambah Buku</h2>
                <p>Isi informasi buku yang akan disimpan.</p>
            </div>
        </div>

        <div class="panel-body">

            <div id="message" class="message"></div>

            <form id="bookForm">
                <input type="hidden" id="bookId">

                <div class="form-grid">

                    <div class="field">
                        <label for="title">Judul Buku</label>
                        <input type="text" id="title"
                            placeholder="Masukkan judul buku" required>
                    </div>

                    <div class="field">
                        <label for="author">Penulis</label>
                        <input type="text" id="author"
                            placeholder="Nama penulis" required>
                    </div>

                    <div class="field">
                        <label for="genre">Genre</label>
                        <input type="text" id="genre"
                            placeholder="Contoh: Fiction" required>
                    </div>

                    <div class="field">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" id="price"
                            min="0" placeholder="Harga buku" required>
                    </div>

                    <div class="field">
                        <label for="stock">Stok</label>
                        <input type="number" id="stock"
                            min="0" placeholder="Jumlah stok" required>
                    </div>

                    <div class="field full">
                        <label for="description">Deskripsi</label>
                        <textarea id="description"
                            placeholder="Deskripsi singkat buku"></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Buku
                    </button>

                    <button type="button" class="btn btn-secondary"
                        onclick="resetForm()">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Katalog Buku</h2>
                <p>Daftar seluruh buku yang tersimpan.</p>
            </div>
        </div>

        <div class="panel-body">

            <div class="table-tools">
                <span id="bookCount">Memuat data...</span>

                <input type="search" id="searchBook"
                    placeholder="Cari judul atau penulis...">
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Genre</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="bookList">
                        <tr>
                            <td colspan="5" class="empty">
                                Memuat data buku...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </section>

</main>

<footer>
    BookSales · Book Management System · 2026
</footer>

<script>
    const API = '/api/books';

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    let allBooks = [];

    function showMessage(message, isError = false) {
        const element = document.getElementById('message');
        element.textContent = message;
        element.className = isError
            ? 'message error'
            : 'message';
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function renderBooks(books) {
        const container = document.getElementById('bookList');

        document.getElementById('bookCount').textContent =
            `${books.length} buku ditemukan`;

        if (!books.length) {
            container.innerHTML = `
                <tr>
                    <td colspan="5" class="empty">
                        Tidak ada buku ditemukan.
                    </td>
                </tr>
            `;
            return;
        }

        container.innerHTML = books.map(book => `
            <tr>
                <td>
                    <div class="book-title">
                        ${escapeHTML(book.title)}
                    </div>
                    <div class="book-author">
                        ${escapeHTML(book.author)}
                    </div>
                </td>

                <td>${escapeHTML(book.genre)}</td>

                <td>
                    Rp ${Number(book.price).toLocaleString('id-ID')}
                </td>

                <td>
                    <span class="stock-badge">
                        ${escapeHTML(book.stock)}
                    </span>
                </td>

                <td>
                    <div class="actions">
                        <button class="btn-edit"
                            onclick="editBook(${Number(book.id)})">
                            Edit
                        </button>

                        <button class="btn-delete"
                            onclick="deleteBook(${Number(book.id)})">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    async function loadBooks() {
        try {
            const response = await fetch(API, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data buku.');
            }

            allBooks = await response.json();

            document.getElementById('totalBooks').textContent =
                allBooks.length;

            const totalStock = allBooks.reduce(
                (total, book) => total + Number(book.stock || 0), 0
            );

            document.getElementById('totalStock').textContent =
                totalStock.toLocaleString('id-ID');

            renderBooks(allBooks);

        } catch (error) {
            showMessage(error.message, true);
        }
    }

    document.getElementById('searchBook')
        .addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();

            const filtered = allBooks.filter(book =>
                String(book.title).toLowerCase().includes(keyword) ||
                String(book.author).toLowerCase().includes(keyword)
            );

            renderBooks(filtered);
        });

    document.getElementById('bookForm')
        .addEventListener('submit', async function(event) {

        event.preventDefault();

        const id = document.getElementById('bookId').value;

        const data = {
            title: document.getElementById('title').value,
            author: document.getElementById('author').value,
            genre: document.getElementById('genre').value,
            price: document.getElementById('price').value,
            stock: document.getElementById('stock').value,
            description: document.getElementById('description').value
        };

        try {
            const response = await fetch(
                id ? `${API}/${id}` : API,
                {
                    method: id ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    JSON.stringify(result.errors || result.message)
                );
            }

            showMessage(result.message || 'Data buku berhasil disimpan.');

            resetForm();
            await loadBooks();

        } catch (error) {
            showMessage(error.message, true);
        }
    });

    async function editBook(id) {
        try {
            const response = await fetch(`${API}/${id}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil detail buku.');
            }

            const book = await response.json();

            document.getElementById('bookId').value = book.id;
            document.getElementById('title').value = book.title;
            document.getElementById('author').value = book.author;
            document.getElementById('genre').value = book.genre;
            document.getElementById('price').value = book.price;
            document.getElementById('stock').value = book.stock;
            document.getElementById('description').value =
                book.description || '';

            document.getElementById('formTitle').textContent =
                'Edit Buku';

            window.scrollTo(0, 0);

        } catch (error) {
            showMessage(error.message, true);
        }
    }

    async function deleteBook(id) {
        if (!confirm('Yakin ingin menghapus buku ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Gagal menghapus buku.'
                );
            }

            showMessage(result.message || 'Buku berhasil dihapus.');

            await loadBooks();

        } catch (error) {
            showMessage(error.message, true);
        }
    }

    function resetForm() {
        document.getElementById('bookForm').reset();
        document.getElementById('bookId').value = '';
        document.getElementById('formTitle').textContent = 'Tambah Buku';
    }

    loadBooks();
</script>

</body>
</html>
