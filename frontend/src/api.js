// one place for every request to the PHP API.
const API_BASE =
  "https://delightful-creation-production-16bd1b42.up.railway.app";

export async function api(url, options = {}) {
  const cleanUrl = url.replace(/^\/api/, "");
  const fullUrl = url.startsWith("http") ? url : `${API_BASE}${cleanUrl}`;

  let response;
  try {
    response = await fetch(fullUrl, {
      credentials: "include",
      ...options,
    });
  } catch {
    // the server is off or the network is down
    throw new Error("Could not reach the server.");
  }

  let data = null;
  try {
    data = await response.json();
  } catch {
    // the answer was not JSON
  }

  // 400, 401, 403, 404, 500... become an Error carrying the server's message
  if (!response.ok) {
    throw new Error(data?.error || "Something went wrong. Please try again.");
  }
  return data;
}
