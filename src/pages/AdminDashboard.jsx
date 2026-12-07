import { Link, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

function AdminDashboard() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  function handleLogout() {
    logout();
    navigate("/");
  }

  return (
    <div className="admin-dashboard">
      <header>
        <h1>BookSales Admin</h1>
        <button onClick={handleLogout}>Logout</button>
      </header>

      <main>
        <h2>Admin Dashboard</h2>
        <p>Welcome, {user?.name}!</p>
        <p>
          You are logged in as <strong>{user?.role}</strong>.
        </p>

        <section className="admin-menu">
          <h3>Book Management</h3>
          <p>Manage books, authors, and genres.</p>

          <ul>
            <li>
              <Link to="/admin/books">Manage Books</Link>
            </li>
            <li>
              <Link to="/admin/authors">Manage Authors</Link>
            </li>
            <li>
              <Link to="/admin/genres">Manage Genres</Link>
            </li>
          </ul>
        </section>
      </main>
    </div>
  );
}

export default AdminDashboard;
