const apiBase = '/Proiect-Tehnologii-Web/api';

document.getElementById('form-register').addEventListener('submit', async function(e) {
    e.preventDefault();

    const username           = document.getElementById('username').value.trim();
    const email              = document.getElementById('email').value.trim();
    const parola             = document.getElementById('parola').value;
    const parola_confirmare  = document.getElementById('parola_confirmare').value;
    const eroareEl           = document.getElementById('eroare-register');

    eroareEl.textContent = '';

    if (!username || !email || !parola || !parola_confirmare) {
        eroareEl.textContent = 'Completează toate câmpurile!';
        return;
    }

    if (parola !== parola_confirmare) {
        eroareEl.textContent = 'Parolele nu coincid!';
        return;
    }

    try {
        const response = await globalApiFetch(apiBase + '/auth/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, email, parola })
        });

        const data = await response.json();

        if (data.success) {
            window.location.href = '/Proiect-Tehnologii-Web/';
        } else {
            eroareEl.textContent = data.eroare ?? 'Eroare la înregistrare.';
        }
    } catch (err) {
        eroareEl.textContent = 'Eroare de rețea. Încearcă din nou.';
    }
});
