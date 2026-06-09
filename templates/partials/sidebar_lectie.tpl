<div class="sidebar-card sidebar-card-cuprins">
    <h2>Cuprins</h2>
    <ul class="cuprins-lista">
        {{#foreach cuprins_items}}
        <li><a href="#{{anchor}}">{{label}}</a></li>
        {{/foreach}}
    </ul>
</div>

<div class="sidebar-card" id="test-card">
    <h2>Test</h2>
    {{#if test_inexistent}}
    <p class="sidebar-text" style="color:#aaa">Această lecție nu are test</p>
    {{/if}}
    {{#if test_neautentificat}}
    <p class="sidebar-info">Timp limită: {{test_minute}} minute</p>
    <p class="sidebar-info">Punctaj maxim: {{test_punctaj_maxim}} puncte</p>
    <a href="{{base_path}}/login" class="btn-sidebar btn-sidebar-verde">Autentifică-te pentru test</a>
    {{/if}}
    {{#if test_neinceput}}
    <p class="sidebar-text">Nu ai dat încă testul</p>
    <p class="sidebar-info">Timp limită: {{test_minute}} minute</p>
    <p class="sidebar-info">Punctaj maxim: {{test_punctaj_maxim}} puncte</p>
    <p class="sidebar-info">Minim de trecere: {{test_punctaj_minim}} puncte</p>
    <a href="{{base_path}}/test/{{test_id}}" class="btn-sidebar btn-sidebar-verde">Începe testul</a>
    {{/if}}
    {{#if test_trecut}}
    <span class="sidebar-badge badge-verde">Test trecut</span>
    <div class="sidebar-scor">{{attempt_score}} / {{test_punctaj_maxim}} puncte</div>
    <p class="sidebar-info">Încercări totale: {{total_attempts}}</p>
    <p class="sidebar-info">Punctaj obținut: {{punctaj_final}} puncte</p>
    <p class="sidebar-text">Felicitări! Ai câștigat planta acestei lecții.</p>
    {{/if}}
    {{#if test_nepromovat}}
    <span class="sidebar-badge badge-rosu">Test nepromovat</span>
    <div class="sidebar-scor">{{attempt_score}} / {{test_punctaj_maxim}} puncte</div>
    <p class="sidebar-info">Încercări totale: {{total_attempts}}</p>
    <p class="sidebar-info">Minim necesar: {{test_punctaj_minim}} puncte</p>
    <a href="{{base_path}}/test/{{test_id}}" class="btn-sidebar btn-sidebar-contur">Încearcă din nou</a>
    {{/if}}
</div>

<div class="sidebar-card" id="comentarii-card">
    <h2>Comentarii</h2>
    <div id="comentarii-lista" class="comentarii-lista">
        <p class="sidebar-text" style="color:#aaa">Se încarcă...</p>
    </div>
    <form id="comentariu-form" class="comentariu-form" style="display:none">
        <textarea id="comentariu-input" class="comentariu-input"
                  maxlength="1000" rows="3"
                  placeholder="Scrie un comentariu..."></textarea>
        <button type="submit" class="btn-sidebar btn-sidebar-verde">Trimite</button>
        <p id="comentariu-eroare" class="sidebar-text" style="color:#a32d2d;display:none"></p>
    </form>
    <p id="comentariu-login" class="sidebar-text" style="display:none">
        <a href="{{base_path}}/login">Autentifică-te</a> pentru a comenta
    </p>
</div>

