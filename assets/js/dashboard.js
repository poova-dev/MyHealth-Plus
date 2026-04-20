// Highlight current active link
document.addEventListener("DOMContentLoaded", () => {
    let path = window.location.pathname.split("/").pop();

    document.querySelectorAll(".nav-item").forEach(item => {
        if (item.getAttribute("href") === path) {
            item.classList.add("active");
        }
    });
});

// API helper (for AI + Search + Backend)
async function api(url, data = {}) {
    let res = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    });

    return await res.json();
}

// Example usage:
// api("../backend/ai_chat.php", { message: "Hello" }).then(r => console.log(r));
