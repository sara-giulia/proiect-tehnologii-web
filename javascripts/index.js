function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function fetchTopGradinari() {
    const container = document.getElementById('top-gradinari-list');
    if (!container) return;

    try {
        const result = await globalApiFetch('/Proiect-Tehnologii-Web/api/clasament?limit=3');
        const response = await result.json();
        const top = response?.data ?? [];

        const emoji = ['🥇', '🥈', '🥉'];

        container.innerHTML = top.slice(0, 3).map((user, i) => {
            const poza = user.poza_profil
                ? `<img src="/Proiect-Tehnologii-Web/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
                : `<div class="poza-mica-placeholder">${encodeHTML((user.username ?? '?')[0].toUpperCase())}</div>`;
            return `<div class="top-rand">
                <span class="medalie">${emoji[i]}</span>
                ${poza}
                <span class="top-username">${encodeHTML(user.username)}</span>
                <span class="top-puncte">${user.puncte} pct</span>
            </div>`;
        }).join('');
    } catch (err) {
        console.error('Nu s-au putut încărca top grădinarii:', err);
    }
}

window.onload = fetchTopGradinari;
