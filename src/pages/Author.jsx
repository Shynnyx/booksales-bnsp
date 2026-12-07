import { useState } from "react";

function Author() {
  const [authors, setAuthors] = useState(() => {
    const savedAuthors = localStorage.getItem("authors");
    return savedAuthors ? JSON.parse(savedAuthors) : [];
  });

  const [authorName, setAuthorName] = useState("");
  const [editingId, setEditingId] = useState(null);

  function handleSubmit(event) {
    event.preventDefault();

    const name = authorName.trim();

    if (!name) {
      alert("Nama author tidak boleh kosong!");
      return;
    }

    const newAuthor = {
      id: Date.now(),
      name,
    };

    const updatedAuthors = [...authors, newAuthor];

    setAuthors(updatedAuthors);
    localStorage.setItem("authors", JSON.stringify(updatedAuthors));
    setAuthorName("");
  }

  function handleDelete(id) {
    const confirmDelete = window.confirm(
      "Yakin ingin menghapus author ini?"
    );

    if (!confirmDelete) return;

    const updatedAuthors = authors.filter(
      (author) => author.id !== id
    );

    setAuthors(updatedAuthors);
    localStorage.setItem("authors", JSON.stringify(updatedAuthors));
  }

  function handleEdit(author) {
    setEditingId(author.id);
    setAuthorName(author.name);
  }

  function handleUpdate(event) {
    event.preventDefault();

    const name = authorName.trim();

    if (!name) {
      alert("Nama author tidak boleh kosong!");
      return;
    }

    const updatedAuthors = authors.map((author) =>
      author.id === editingId ? { ...author, name } : author
    );

    setAuthors(updatedAuthors);
    localStorage.setItem("authors", JSON.stringify(updatedAuthors));

    setEditingId(null);
    setAuthorName("");
  }

  function handleCancelEdit() {
    setEditingId(null);
    setAuthorName("");
  }

  return (
    <div className="genre-page">
      <div className="page-header">
        <h1>Author Management</h1>
        <p>Kelola data author buku BookSales.</p>
      </div>

      <div className="genre-card">
        <h2>{editingId === null ? "Tambah Author" : "Edit Author"}</h2>

        <form
          onSubmit={editingId === null ? handleSubmit : handleUpdate}
          className="genre-form"
        >
          <input
            type="text"
            placeholder="Masukkan nama author..."
            value={authorName}
            onChange={(event) => setAuthorName(event.target.value)}
          />

          <button type="submit">
            {editingId === null ? "Tambah Author" : "Simpan Perubahan"}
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
        <h2>Daftar Author</h2>

        {authors.length === 0 ? (
          <p>Belum ada data author.</p>
        ) : (
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Author</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>
              {authors.map((author, index) => (
                <tr key={author.id}>
                  <td>{index + 1}</td>
                  <td>{author.name}</td>
                  <td>
                    <button
                      type="button"
                      className="btn-edit"
                      onClick={() => handleEdit(author)}
                    >
                      Edit
                    </button>

                    <button
                      type="button"
                      className="btn-delete"
                      onClick={() => handleDelete(author.id)}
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

export default Author;
