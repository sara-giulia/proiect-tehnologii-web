function encodeHTML(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

async function fetchTopGradinari() {
    const container = document.getElementById('top-gradinari-list');
    if (!container) return;

    try {
        const result = await fetch('/Proiect-Tehnologii-Web/api/clasament?limit=3');
        const response = await result.json();
        const top = response?.data ?? [];

        const medalii  = ['medalie-aur', 'medalie-argint', 'medalie-bronz'];
        const etichete = ['Aur', 'Argint', 'Bronz'];

        container.innerHTML = top.slice(0, 3).map((user, i) =>
            `<div class="top-rand">
                <span class="medalie ${medalii[i]}">${etichete[i]}</span>
                <span class="top-username">${encodeHTML(user.username)}</span>
                <span class="top-puncte">${user.puncte} pct</span>
            </div>`
        ).join('');
    } catch (err) {
        console.error('Nu s-au putut încărca top grădinarii:', err);
    }
}

window.onload = fetchTopGradinari;
