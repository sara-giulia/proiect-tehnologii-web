<nav>
    <a href="{{base_path}}/" class="nav-brand">Gardening Tutor</a>
    <button type="button" class="nav-toggle" aria-label="Meniu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
    <div class="nav-links">
        <a href="{{base_path}}/lectii">Lecții</a>
        <a href="{{base_path}}/gradina">Grădina mea</a>
        <a href="{{base_path}}/clasament">Clasament</a>
        <a href="{{base_path}}/help">Ajutor</a>
        {{#if user_id}}
        <a href="{{base_path}}/profil" id="nav-username">
            Contul meu: {{username}}
        </a>
        {{else}}
        <a href="{{base_path}}/login">
            Intră în cont
        </a>
        {{/if}}
    </div>
</nav>

