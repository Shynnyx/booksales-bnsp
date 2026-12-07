
import { useState } from "react";

function Genre() {
  const [genres, setGenres] = useState(() => {
    const savedGenres = localStorage.getItem("genres");
    return savedGenres ? JSON.parse(savedGenres) : [];
  });

  const [genreName, setGenreName] = useState("");
  const [editingId, setEditingId] = useState(null);

  function handleSubmit(event) {
    event.preventDefault();

    const name = genreName.trim();

    if (!name) {
      alert("Nama genre tidak boleh kosong!");
      return;
    }

    const newGenre = {
      id: Date.now(),
      name,
    };

    const updatedGenres = [...genres, newGenre];

    setGenres(updatedGenres);
    localStorage.setItem("genres", JSON.stringify(updatedGenres));
    setGenreName("");
  }

  function handleDelete(id) {
    const confirmDelete = window.confirm(
      "Yakin ingin menghapus genre ini?"
    );

    if (!confirmDelete) return;

    const updatedGenres = genres.filter(
      (genre) => genre.id !== id
    );

    setGenres(updatedGenres);
    localStorage.setItem("genres", JSON.stringify(updatedGenres));
  }

  function handleEdit(genre) {
    setEditingId(genre.id);
    setGenreName(genre.name);
  }

  function handleUpdate(event) {
    event.preventDefault();

    const name = genreName.trim();

    if (!name) {
      alert("Nama genre tidak boleh kosong!");
      return;
    }

    const updatedGenres = genres.map((genre) =>
      genre.id === editingId ? { ...genre, name } : genre
    );

    setGenres(updatedGenres);
    localStorage.setItem("genres", JSON.stringify(updatedGenres));

    setEditingId(null);
    setGenreName("");
  }

  function handleCancelEdit() {
    setEditingId(null);
    setGenreName("");
  }

  return (
    <div className="genre-page">
      <div className="page-header">
        <h1>Genre Management</h1>
        <p>Kelola kategori genre buku BookSales.</p>
      </div>

      <div className="genre-card">
        <h2>{editingId === null ? "Tambah Genre" : "Edit Genre"}</h2>

        <form
          onSubmit={editingId === null ? handleSubmit : handleUpdate}
          className="genre-form"
        >
          <input
            type="text"
            placeholder="Masukkan nama genre..."
            value={genreName}
            onChange={(event) => setGenreName(event.target.value)}
          />

          <button type="submit">
            {editingId === null ? "Tambah Genre" : "Simpan Perubahan"}
          </button>

          {editingId !== null && (
            <button
              type="button"
              className="btn-cancel"
              onClick={handleCancelEdit}
            >
              Batal
            </button>
          )}
        </form>
      </div>

      <div className="genre-card">
        <h2>Daftar Genre</h2>

        {genres.length === 0 ? (
          <p>Belum ada data genre.</p>
        ) : (
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Genre</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>
              {genres.map((genre, index) => (
                <tr key={genre.id}>
                  <td>{index + 1}</td>
                  <td>{genre.name}</td>
                  <td>
                    <button
                      type="button"
                      className="btn-edit"
                      onClick={() => handleEdit(genre)}
                    >
                      Edit
                    </button>

                    <button
                      type="button"
                      className="btn-delete"
                      onClick={() => handleDelete(genre.id)}
                    >
                      Hapus
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
    </div>
  );
}

export default Genre;
