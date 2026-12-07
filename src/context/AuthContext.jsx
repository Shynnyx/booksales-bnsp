import { createContext, useContext, useState } from "react";

const AuthContext = createContext(null);

const API_URL = "http://127.0.0.1:8000/api";

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    const savedUser = localStorage.getItem("booksales_user");
    return savedUser ? JSON.parse(savedUser) : null;
  });

  async function login(email, password) {
    try {
      const response = await fetch(`${API_URL}/login`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify({ email, password }),
      });

      const result = await response.json();

      if (!response.ok) {
        return {
          success: false,
          message: result.message || "Login gagal.",
        };
      }

      const userSession = result.user;

      localStorage.setItem(
        "booksales_user",
        JSON.stringify(userSession)
      );
      localStorage.setItem("booksales_token", result.token);

      setUser(userSession);

      return {
        success: true,
        user: userSession,
      };
    } catch (error) {
      return {
        success: false,
        message: "Tidak dapat terhubung ke backend Laravel.",
      };
    }
  }

  async function logout() {
    const token = localStorage.getItem("booksales_token");

    if (token) {
      try {
        await fetch(`${API_URL}/logout`, {
          method: "POST",
          headers: {
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        });
      } catch (error) {
        console.error("Logout API error:", error);
      }
    }

    localStorage.removeItem("booksales_user");
    localStorage.removeItem("booksales_token");
    setUser(null);
  }

  return (
    <AuthContext.Provider value={{ user, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
