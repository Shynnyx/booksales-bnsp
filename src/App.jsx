import { Routes, Route, Link } from "react-router-dom";

import Home from "./pages/Home";
import Login from "./pages/Login";
import Profile from "./pages/Profile";
import AdminDashboard from "./pages/AdminDashboard";

import Genre from "./pages/Genre";
import Author from "./pages/Author";
import Book from "./pages/Book";

import ProtectedRoute from "./component/ProtectedRoute";
import { useAuth } from "./context/AuthContext";

import "./App.css";

function App() {
  return (
    <Routes>
      {/* Public routes */}
      <Route path="/" element={<Home />} />
      <Route path="/login" element={<Login />} />

      {/* Route for all logged-in users */}
      <Route element={<ProtectedRoute />}>
        <Route path="/profile" element={<Profile />} />
      </Route>

      {/* Admin-only routes */}
      <Route element={<ProtectedRoute allowedRole="admin" />}>
        <Route path="/admin" element={<AdminDashboard />} />

        <Route
          path="/admin/genres"
          element={
            <AdminPage title="Genre Management">
              <Genre />
            </AdminPage>
          }
        />

        <Route
          path="/admin/authors"
          element={
            <AdminPage title="Author Management">
              <Author />
            </AdminPage>
          }
        />

        <Route
          path="/admin/books"
          element={
            <AdminPage title="Book Management">
              <Book />
            </AdminPage>
          }
        />
      </Route>

      {/* Fallback */}
      <Route path="*" element={<NotFound />} />
    </Routes>
  );
}

function AdminPage({ title, children }) {
  const { user, logout } = useAuth();

  return (
    <div className="app">
      <aside className="sidebar">
        <h2>BookSales</h2>
        <p>Admin Panel</p>

        <nav>
          <Link to="/admin">Dashboard</Link>
          <Link to="/admin/genres">Genre</Link>
          <Link to="/admin/authors">Author</Link>
          <Link to="/admin/books">Book</Link>
        </nav>

        <p>Signed in as {user?.name}</p>

        <button onClick={logout}>
          Logout
        </button>
      </aside>

      <main className="content">
        <h1>{title}</h1>
        {children}
      </main>
    </div>
  );
}

function NotFound() {
  return (
    <div className="not-found">
      <h1>404 - Page Not Found</h1>
      <Link to="/">Back to Home</Link>
    </div>
  );
}

export default App;
