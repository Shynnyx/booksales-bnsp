import { Link, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

function Profile() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  function handleLogout() {
    logout();
    navigate("/");
  }

  return (
    <div className="profile-page">
      <header>
        <h1>BookSales</h1>
        <Link to="/">Home</Link>
      </header>

      <main>
        <h2>My Profile</h2>
        <p>Welcome, {user?.name}!</p>

        <div className="profile-card">
          <p>
            <strong>Name:</strong> {user?.name}
          </p>
          <p>
            <strong>Email:</strong> {user?.email}
          </p>
          <p>
            <strong>Role:</strong> {user?.role}
          </p>
        </div>

        <button onClick={handleLogout}>Logout</button>
      </main>
    </div>
  );
}

export default Profile;
