function escapeHtml(value) {
  return String(value ?? "").replace(/[&<>"']/g, (c) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;",
  }[c]));
}

async function apiRequest(path, options) {
  const res = await fetch(`api/${path}`, {
    credentials: "same-origin",
    headers: { "Content-Type": "application/json" },
    ...options,
  });
  let data = null;
  try { data = await res.json(); } catch (e) { /* empty body */ }
  if (!res.ok) {
    throw new Error((data && data.error) || `Request failed (${res.status})`);
  }
  return data;
}

async function apiGet(path, params) {
  const qs = params ? "?" + new URLSearchParams(params).toString() : "";
  return apiRequest(path + qs, { method: "GET" });
}

async function apiPost(path, body) {
  return apiRequest(path, { method: "POST", body: JSON.stringify(body || {}) });
}

async function requireAuth() {
  try {
    const me = await apiGet("whoami.php");
    if (!me || !me.loggedIn) {
      window.location.href = "login.php";
      return null;
    }
    return me;
  } catch (e) {
    window.location.href = "login.php";
    return null;
  }
}

async function fillNavAuth() {
  const slot = document.getElementById("nav-auth");
  if (!slot) return;
  try {
    const me = await apiGet("whoami.php");
    if (me && me.loggedIn) {
      slot.innerHTML = `<a href="dashboard.html">Dashboard</a><a href="logout.php">Logout</a>`;
      window.__loggedIn = true;
    } else {
      slot.innerHTML = `<a href="login.php">Login</a><a href="register.php">Sign Up</a>`;
      window.__loggedIn = false;
    }
  } catch (e) {
    slot.innerHTML = `<a href="login.php">Login</a><a href="register.php">Sign Up</a>`;
    window.__loggedIn = false;
  }
}

fillNavAuth();
