// populeaza widget-ul "Top gradinari" de pe homepage cu primii 3 din clasament
async function fetchTopGradinari() {
    const container = document.getElementById('top-gradinari-list');
    if (!container) return; // pagina nu are widget-ul (ex. utilizator neautentificat) → ies tacut

    try {
        // globalApiFetch (din global.js) trateaza singur 401/ban si reinnoirea JWT
        const result = await globalApiFetch(`${window.APP_BASE_PATH}/api/clasament?limit=3`);
        const response = await result.json();
        const top = response?.data ?? [];

        const emoji = ['🥇', '🥈', '🥉'];

        container.innerHTML = top.slice(0, 3).map((user, i) => {
            // fallback: daca user-ul nu are poza, afiseaza initiala din username intr-un cerc
            const poza = user.poza_profil
                ? `<img src="${window.APP_BASE_PATH}/${encodeHTML(user.poza_profil)}" alt="poza" class="poza-mica">`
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
