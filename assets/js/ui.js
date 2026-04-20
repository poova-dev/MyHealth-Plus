/* ui.js — shared UI helpers */

// API wrapper
async function apiCall(url, data = {}, method = "POST") {
    const response = await fetch(url, {
        method,
        headers: { "Content-Type": "application/json" },
        body: method === "POST" ? JSON.stringify(data) : null
    });
    return await response.json();
}

// Show loader
function showLoader() {
    const el = document.getElementById("loader");
    if (el) el.style.display = "flex";
}

// Hide loader
function hideLoader() {
    const el = document.getElementById("loader");
    if (el) el.style.display = "none";
}

// Toast message
function toast(msg, type = "success") {
    let t = document.createElement("div");
    t.className = "toast " + type;
    t.innerText = msg;

    document.body.appendChild(t);

    setTimeout(() => t.classList.add("show"), 50);
    setTimeout(() => {
        t.classList.remove("show");
        setTimeout(() => t.remove(), 300);
    }, 3000);
}
