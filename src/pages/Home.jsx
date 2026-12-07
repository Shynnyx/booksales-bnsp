import { Link } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

function Home() {
  const { user } = useAuth();

  return (
    <div className="home-page">
      <header className="home-header">
        <h1>BookSales</h1>

        <nav>
          {user ? (
            user.role === "admin" ? (
              <Link to="/admin">Admin Dashboard</Link>
            ) : (
              <Link to="/profile">My Profile</Link>
            )
          ) : (
            <Link to="/login">Login</Link>
          )}
        </nav>
      </header>

      <main className="home-content">
        <h2>Welcome to BookSales</h2>
        <p>
          Discover your favorite books and explore our collection.
        </p>

        {!user && (
          <Link to="/login" className="home-login-button">
            Get Started
          </Link>
        )}
      </main>
    </div>
  );
}

export default Home;
