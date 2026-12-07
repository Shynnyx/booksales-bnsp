import { useEffect, useState } from "react";
import "./Book.css";

const API_URL = "http://127.0.0.1:8000/api";

function getToken() {
  return (
    localStorage.getItem("booksales_token") ||
    localStorage.getItem("token") ||
    localStorage.getItem("access_token") ||
    localStorage.getItem("authToken") ||
    ""
  );
}

async function apiRequest(endpoint, options = {}) {
  const token = getToken();

  const response = await fetch(`${API_URL}${endpoint}`, {
    ...options,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  });

  const result = await response.json().catch(() => ({}));

  if (!response.ok) {
    const validationErrors = result.errors
      ? Object.values(result.errors).flat().join("\n")
      : "";

    throw new Error(
      validationErrors ||
        result.message ||
        `Request gagal (${response.status})`
    );
  }

  return result;
}

function getData(result) {
  if (Array.isArray(result)) return result;
  if (Array.isArray(result?.data)) return result.data;
  return [];
}

function Book() {
  const [books, setBooks] = useState([]);
  const [authors, setAuthors] = useState([]);
  const [genres, setGenres] = useState([]);

  const [form, setForm] = useState({
    title: "",
    description: "",
    author_id: "",
    genre_id: "",
    price: "",
    stock: "",
    cover_photo: "",
  });

  const [editingId, setEditingId] = useState(null);
  const [search, setSearch] = useState("");
  const [selectedGenre, setSelectedGenre] = useState("");
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    loadData();
  }, []);

  async function loadData() {
    setLoading(true);
    setError("");

    try {
      const [booksResult, authorsResult, genresResult] =
        await Promise.all([
          apiRequest("/books"),
          apiRequest("/authors"),
          apiRequest("/genres"),
        ]);

      setBooks(getData(booksResult));
      setAuthors(getData(authorsResult));
      setGenres(getData(genresResult));
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  }

  function handleChange(event) {
    const { name, value } = event.target;

    setForm((previousForm) => ({
      ...previousForm,
      [name]: value,
    }));
  }

  function resetForm() {
    setEditingId(null);
    setForm({
      title: "",
      description: "",
      author_id: "",
      genre_id: "",
      price: "",
      stock: "",
      cover_photo: "",
    });
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setError("");

    if (
      !form.title.trim() ||
      !form.description.trim() ||
      !form.author_id ||
      !form.genre_id ||
      form.price === "" ||
      form.stock === "" ||
      !form.cover_photo.trim()
    ) {
      setError("Semua kolom wajib diisi.");
      return;
    }

    if (Number(form.price) < 0 || Number(form.stock) < 0) {
      setError("Harga dan stok tidak boleh negatif.");
      return;
    }

    const payload = {
      title: form.title.trim(),
      description: form.description.trim(),
      author_id: Number(form.author_id),
      genre_id: Number(form.genre_id),
      price: Number(form.price),
      stock: Number(form.stock),
      cover_photo: form.cover_photo.trim(),
    };

    setSaving(true);

    try {
      if (editingId === null) {
        await apiRequest("/books", {
          method: "POST",
          body: JSON.stringify(payload),
        });

        alert("Buku berhasil ditambahkan!");
      } else {
        await apiRequest(`/books/${editingId}`, {
          method: "PUT",
          body: JSON.stringify(payload),
        });

        alert("Buku berhasil diperbarui!");
      }

      resetForm();
      await loadData();
    } catch (err) {
      setError(err.message);
    } finally {
      setSaving(false);
    }
  }

  function handleEdit(book) {
    setEditingId(book.id);

    setForm({
      title: book.title || "",
      description: book.description || "",
      author_id: String(book.author_id ?? book.author?.id ?? ""),
      genre_id: String(book.genre_id ?? book.genre?.id ?? ""),
      price: String(book.price ?? ""),
      stock: String(book.stock ?? ""),
      cover_photo: book.cover_photo || "",
    });

    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  async function handleDelete(id) {
    const confirmed = window.confirm(
      "Yakin ingin menghapus buku ini?"
    );

    if (!confirmed) return;

    setError("");

    try {
      await apiRequest(`/books/${id}`, {
        method: "DELETE",
      });

      alert("Buku berhasil dihapus!");

      if (String(editingId) === String(id)) {
        resetForm();
      }

      await loadData();
    } catch (err) {
      setError(err.message);
    }
  }

  function getAuthorName(book) {
    if (book.author?.name) return book.author.name;

    const author = authors.find(
      (item) => String(item.id) === String(book.author_id)
    );

    return author?.name || "-";
  }

  function getGenreName(book) {
    if (book.genre?.name) return book.genre.name;

    const genre = genres.find(
      (item) => String(item.id) === String(book.genre_id)
    );

    return genre?.name || "-";
  }

  const totalStock = books.reduce(
    (total, book) => total + Number(book.stock || 0),
    0
  );

  const lowStockBooks = books.filter(
    (book) => Number(book.stock || 0) <= 5
  ).length;

  const filteredBooks = books.filter((book) => {
    const searchText = search.toLowerCase();

    const title = String(book.title || "").toLowerCase();
    const author = String(getAuthorName(book)).toLowerCase();
    const genre = String(getGenreName(book)).toLowerCase();

    const matchesSearch =
      title.includes(searchText) ||
      author.includes(searchText) ||
      genre.includes(searchText);

    const matchesGenre =
      selectedGenre === "" ||
      String(book.genre_id ?? book.genre?.id) === selectedGenre;

    return matchesSearch && matchesGenre;
  });

  return (
    <div className="book-page">
      <div className="book-page-header">
        <div>
          <h1>Book Management</h1>
          <p>Kelola data buku BookSales.</p>
        </div>
      </div>

      {error && (
        <div className="book-notice">
          <strong>Terjadi kesalahan:</strong>
          <p>{error}</p>
          <button type="button" onClick={loadData}>
            Coba lagi
          </button>
        </div>
      )}

      <div className="book-summary">
        <div className="book-summary-card">
          <p>Total Buku</p>
          <h2>{books.length}</h2>
          <span>Judul buku terdaftar</span>
        </div>

        <div className="book-summary-card">
          <p>Total Stok</p>
          <h2>{totalStock.toLocaleString("id-ID")}</h2>
          <span>Seluruh stok buku</span>
        </div>

        <div className="book-summary-card">
          <p>Stok Menipis</p>
          <h2>{lowStockBooks}</h2>
          <span>Stok 5 atau kurang</span>
        </div>
      </div>

      <section className="book-panel">
        <div className="book-panel-header">
          <h2>{editingId === null ? "Tambah Buku" : "Edit Buku"}</h2>
          {editingId !== null && (
            <span className="book-edit-label">Mode Edit</span>
          )}
        </div>

        <form className="book-form" onSubmit={handleSubmit}>
          <div className="book-form-field">
            <label htmlFor="book-title">Judul Buku</label>
            <input
              id="book-title"
              type="text"
              name="title"
              placeholder="Masukkan judul buku"
              value={form.title}
              onChange={handleChange}
              required
            />
          </div>

          <div className="book-form-field">
            <label htmlFor="book-description">Deskripsi</label>
            <textarea
              id="book-description"
              name="description"
              placeholder="Masukkan deskripsi buku"
              value={form.description}
              onChange={handleChange}
              required
            />
          </div>

          <div className="book-form-field">
            <label htmlFor="book-author">Author</label>
            <select
              id="book-author"
              name="author_id"
              value={form.author_id}
              onChange={handleChange}
              required
            >
              <option value="">Pilih Author</option>
              {authors.map((author) => (
                <option key={author.id} value={String(author.id)}>
                  {author.name}
                </option>
              ))}
            </select>
          </div>

          <div className="book-form-field">
            <label htmlFor="book-genre">Genre</label>
            <select
              id="book-genre"
              name="genre_id"
              value={form.genre_id}
              onChange={handleChange}
              required
            >
              <option value="">Pilih Genre</option>
              {genres.map((genre) => (
                <option key={genre.id} value={String(genre.id)}>
                  {genre.name}
                </option>
              ))}
            </select>
          </div>

          <div className="book-form-field">
            <label htmlFor="book-price">Harga</label>
            <input
              id="book-price"
              type="number"
              name="price"
              placeholder="Masukkan harga"
              min="0"
              step="0.01"
              value={form.price}
              onChange={handleChange}
              required
            />
          </div>

          <div className="book-form-field">
            <label htmlFor="book-stock">Stok</label>
            <input
              id="book-stock"
              type="number"
              name="stock"
              placeholder="Masukkan stok"
              min="0"
              step="1"
              value={form.stock}
              onChange={handleChange}
              required
            />
          </div>

          <div className="book-form-field">
            <label htmlFor="book-cover">Cover Photo (URL)</label>
            <input
              id="book-cover"
              type="text"
              name="cover_photo"
              placeholder="Masukkan URL cover buku"
              value={form.cover_photo}
              onChange={handleChange}
              required
            />
          </div>

          <div className="book-form-actions">
            <button
              type="submit"
              className="book-btn-primary"
              disabled={saving}
            >
              {saving
                ? "Menyimpan..."
                : editingId === null
                  ? "Tambah Buku"
                  : "Simpan Perubahan"}
            </button>

            {editingId !== null && (
              <button
                type="button"
                className="book-btn-secondary"
                onClick={resetForm}
              >
                Batal
              </button>
            )}
          </div>
        </form>

        {authors.length === 0 && (
          <p className="book-notice">
            Tambahkan data Author terlebih dahulu melalui menu Author.
          </p>
        )}

        {genres.length === 0 && (
          <p className="book-notice">
            Tambahkan data Genre terlebih dahulu melalui menu Genre.
          </p>
        )}
      </section>

      <section className="book-panel">
        <div className="book-panel-header">
          <h2>Daftar Buku</h2>
          <span className="book-count">
            {filteredBooks.length} buku
          </span>
        </div>

        <div className="book-filter">
          <input
            type="text"
            placeholder="Cari judul, author, atau genre..."
            value={search}
            onChange={(event) => setSearch(event.target.value)}
          />

          <select
            value={selectedGenre}
            onChange={(event) => setSelectedGenre(event.target.value)}
          >
            <option value="">Semua Genre</option>
            {genres.map((genre) => (
              <option key={genre.id} value={String(genre.id)}>
                {genre.name}
              </option>
            ))}
          </select>
        </div>

        {loading ? (
          <div className="book-empty-state">
            <h3>Memuat data buku...</h3>
          </div>
        ) : filteredBooks.length === 0 ? (
          <div className="book-empty-state">
            <h3>Buku tidak ditemukan</h3>
            <p>Coba ubah kata pencarian atau filter genre.</p>
          </div>
        ) : (
          <div className="book-table-wrapper">
            <table className="book-table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Judul</th>
                  <th>Author</th>
                  <th>Genre</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                {filteredBooks.map((book, index) => (
                  <tr key={book.id}>
                    <td>{index + 1}</td>
                    <td className="book-title-cell">{book.title}</td>
                    <td>{getAuthorName(book)}</td>
                    <td>{getGenreName(book)}</td>
                    <td>
                      Rp{Number(book.price || 0).toLocaleString("id-ID")}
                    </td>
                    <td>
                      <span
                        className={
                          Number(book.stock) <= 5
                            ? "book-stock-low"
                            : "book-stock-normal"
                        }
                      >
                        {book.stock}
                      </span>
                    </td>
                    <td className="book-action-cell">
                      <button
                        type="button"
                        className="book-btn-edit"
                        onClick={() => handleEdit(book)}
                      >
                        Edit
                      </button>

                      <button
                        type="button"
                        className="book-btn-delete"
                        onClick={() => handleDelete(book.id)}
                      >
                        Hapus
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </section>
    </div>
  );
}

export default Book;
