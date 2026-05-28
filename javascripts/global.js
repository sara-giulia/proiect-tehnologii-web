/*
    Wrapper global pentru fetch, care asigura ca raspunsul primit este JSON dar si faptul ca 
    utilizatorii banati sunt redirectionati catre o pagina corespunzatoare
*/

window.globalApiFetch = async function(url, options = {}) {
    const response = await fetch(url, options);

    let data = null;
    const contentType = response.headers.get('content-type') || '';

    if (contentType.includes('application/json')) {
        data = await response.clone().json();
    }

    if (response.status === 403 && data?.code === 'ACCOUNT_BANNED') {
        window.location.href = data.redirect || '/Proiect-Tehnologii-Web/banned';
        return null;
    }

    return response;
};

document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href*="/logout"]');
    if (!link) return;
    e.preventDefault();
    fetch('/Proiect-Tehnologii-Web/api/auth/logout', { method: 'POST' })
        .finally(() => { window.location.href = '/Proiect-Tehnologii-Web/'; });
});
