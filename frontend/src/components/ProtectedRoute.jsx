import { useEffect, useState } from "react";
import { Navigate, Outlet } from "react-router-dom";
import { api } from "../api"; // استيراد دالة api

export default function ProtectedRoute() {
  const [status, setStatus] = useState("checking"); // "checking" | "in" | "out"

  useEffect(() => {
    // Ask the server whether the session is still valid.
    api("/api/me.php")
      .then(() => {
        setStatus("in");
      })
      .catch(() => {
        // Session is gone: clear the display hints too.
        localStorage.removeItem("userName");
        localStorage.removeItem("userEmail");
        setStatus("out");
      });
  }, []);

  if (status === "checking") {
    return <p className="container">Loading...</p>;
  }

  return status === "in" ? <Outlet /> : <Navigate to="/login" replace />;
}
