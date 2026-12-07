<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookSales — The Reading Room</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Georgia&display=swap" rel="stylesheet">

    <style>
        :root {
            --paper: #faf9f6;
            --white: #ffffff;
            --ink: #292923;
            --muted: #85847c;
            --line: #e8e6df;
            --accent: #8a6548;
            --soft: #f0eee8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        header {
            height: 76px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
        }

        .brand {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--accent);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: #66665f;
            font-size: 13px;
            text-decoration: none;
        }

        .logout {
            background: transparent;
            border: 1px solid #bdb9ae;
            padding: 9px 17px;
            color: var(--ink);
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: var(--ink);
            color: white;
            border-color: var(--ink);
        }

        .container {
            max-width: 1120px;
            margin: auto;
            padding: 0 25px;
        }

        .intro {
            padding: 65px 0 45px;
            border-bottom: 1px solid var(--line);
        }

        .eyebrow {
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .intro h1 {
            font-family: Georgia, serif;
            font-size: clamp(34px, 5vw, 53px);
            font-weight: normal;
            letter-spacing: -1.8px;
            margin: 15px 0 12px;
        }

        .intro p {
            max-width: 510px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .catalog {
            padding: 42px 0 75px;
        }

        .catalog-top {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 28px;
        }

        .catalog-top h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: normal;
        }

        .catalog-top p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .search {
            width: 235px;
            padding: 11px 13px;
            border: 1px solid var(--line);
            background: white;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        .search:focus {
            border-color: var(--accent);
        }

        #book-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px 25px;
        }

        .book-card {
            min-width: 0;
        }

        .cover {
            height: 245px;
            padding: 23px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background: #e8dfd1;
            color: #493d30;
            border: 1px solid #e2dbce;
        }

        .cover .cover-label {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .cover .cover-title {
            font-family: Georgia, serif;
            font-size: 26px;
            line-height: 1.12;
            overflow-wrap: anywhere;
        }

        .cover .cover-author {
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .book-card:nth-child(3n + 2) .cover {
            background: #dce2d8;
            color: #344235;
            border-color: #d2d9cf;
        }

        .book-card:nth-child(3n) .cover {
            background: #e5d8d0;
            color: #573d35;
            border-color: #ddcec5;
        }

        .book-info {
            padding-top: 15px;
        }

        .genre {
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .book-info h3 {
            font-family: Georgia, serif;
            font-size: 20px;
            font-weight: normal;
            margin: 8px 0 5px;
        }

        .author {
            color: var(--muted);
            font-size: 12px;
        }

        .description {
            color: #77766e;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--line);
            margin-top: 15px;
            padding-top: 12px;
        }

        .price {
            font-size: 14px;
            font-weight: 700;
        }

        .stock {
            font-size: 11px;
            color: var(--muted);
        }

        .empty {
            grid-column: 1 / -1;
            padding: 55px 20px;
            text-align: center;
            color: var(--muted);
            border: 1px solid var(--line);
            background: white;
            font-size: 13px;
        }

        footer {
            border-top: 1px solid var(--line);
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 11px;
        }

        @media (max-width: 760px) {
            header {
                padding: 0 5%;
            }

            nav {
                gap: 12px;
            }

            #book-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 25px 15px;
            }

            .cover {
                height: 210px;
                padding: 15px;
            }

            .cover .cover-title {
                font-size: 21px;
            }
        }

        @media (max-width: 480px) {
            nav a {
                display: none;
            }

            .catalog-top {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                width: 100%;
            }

            #book-list {
                grid-template-columns: 1fr;
            }

            .cover {
                height: 260px;
            }

            footer {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">book<span>sales.</span></div>

    <nav>
        <a href="/customer/books">Collection</a>
        <a href="#catalog">Books</a>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout" type="submit">Sign out</button>
        </form>
    </nav>
</header>

<div class="container">

    <section class="intro">
        <div class="eyebrow">A place for readers</div>
        <h1>Stories worth<br>spending time with.</h1>
        <p>
            Temukan buku pilihan untuk menemani perjalanan,
            menambah wawasan, dan membuka perspektif baru.
        </p>
    </section>

    <main class="catalog" id="catalog">
        <div class="catalog-top">
            <div>
                <h2>Book Collection</h2>
                <p id="book-count">Loading collection...</p>
            </div>

            <input
                type="search"
                id="search"
                class="search"
                placeholder="Search by title or author..."
            >
        </div>

        <div id="book-list">
            <div class="empty">Loading books...</div>
        </div>
    </main>

</div>

<footer>
    <span>© 2026 BookSales</span>
    <span>Made for people who love reading.</span>
</footer>

<script>
    const list = document.getElementById('book-list');
    const count = document.getElementById('book-count');
    const search = document.getElementById('search');

    let allBooks = [];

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
        count.textContent = `${books.length} books available`;

        if (!books.length) {
            list.innerHTML = `
                <div class="empty">No books found.</div>
            `;
            return;
        }

        list.innerHTML = books.map(book => `
            <article class="book-card">
                <div class="cover">
                    <span class="cover-label">
                        ${escapeHTML(book.genre || 'Book Collection')}
                    </span>

                    <span class="cover-title">
                        ${escapeHTML(book.title)}
                    </span>

                    <span class="cover-author">
                        ${escapeHTML(book.author)}
                    </span>
                </div>

                <div class="book-info">
                    <span class="genre">
                        ${escapeHTML(book.genre || 'General')}
                    </span>

                    <h3>${escapeHTML(book.title)}</h3>

                    <p class="author">
                        by ${escapeHTML(book.author)}
                    </p>

                    <p class="description">
                        ${escapeHTML(book.description || 'A book waiting to be discovered.')}
                    </p>

                    <div class="book-meta">
                        <span class="price">
                            Rp${Number(book.price || 0).toLocaleString('id-ID')}
                        </span>

                        <span class="stock">
                            ${Number(book.stock || 0)} in stock
                        </span>
                    </div>
                </div>
            </article>
        `).join('');
    }

    fetch('/api/books', {
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to load books');
        }

        return response.json();
    })
    .then(books => {
        if (!Array.isArray(books)) {
            throw new Error('Invalid book data');
        }

        allBooks = books;
        renderBooks(allBooks);
    })
    .catch(error => {
        list.innerHTML = `
            <div class="empty">
                Unable to load books. Please refresh the page.
            </div>
        `;

        count.textContent = 'Loading failed';
        console.error(error);
    });

    search.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        const filtered = allBooks.filter(book =>
            String(book.title || '').toLowerCase().includes(keyword) ||
            String(book.author || '').toLowerCase().includes(keyword) ||
            String(book.genre || '').toLowerCase().includes(keyword)
        );

        renderBooks(filtered);
    });
</script>

</body>
</html>
