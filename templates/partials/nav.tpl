<nav>
    <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
    <a href="/Proiect-Tehnologii-Web/lectii">Lecții</a>
    <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
    <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
    <a href="/Proiect-Tehnologii-Web/help">Ajutor</a>
    {{#if user_id}}
    <a href="/Proiect-Tehnologii-Web/profil" id="nav-username">
        Contul meu: {{username}}
    </a>
    {{else}}
    <a href="/Proiect-Tehnologii-Web/login">
        Intră în cont
    </a>
    {{/if}}
</nav>
