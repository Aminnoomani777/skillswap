<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Skillswap</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 420px; margin: 2rem auto; padding: 0 1rem; }
        label { display: block; margin-top: 1rem; font-weight: 600; }
        input { width: 100%; box-sizing: border-box; padding: 0.5rem; margin-top: 0.25rem; }
        button { margin-top: 1.25rem; padding: 0.6rem 1.2rem; cursor: pointer; }
        .msg { margin-top: 1rem; padding: 0.75rem; border-radius: 6px; }
        .msg.error { background: #fee; color: #800; border: 1px solid #f88; }
        .msg.success { background: #efe; color: #060; border: 1px solid #8c8; }
        .field-error { color: #c00; font-size: 0.9rem; margin-top: 0.25rem; }
    </style>
</head>
<body>

<h1>Connexion</h1>

<form id="login-form" novalidate>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" autocomplete="email" required>
    <div id="err-email" class="field-error" hidden></div>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" autocomplete="current-password" required>
    <div id="err-password" class="field-error" hidden></div>

    <button type="submit" id="btn-submit">Se connecter</button>
</form>

<div id="message" class="msg" hidden></div>

<script>
(function () {
    var form = document.getElementById('login-form');
    var messageEl = document.getElementById('message');
    var btn = document.getElementById('btn-submit');

    function clearFieldErrors() {
        ['email', 'password'].forEach(function (name) {
            var el = document.getElementById('err-' + name);
            el.textContent = '';
            el.hidden = true;
        });
    }

    function showFieldErrors(errors) {
        if (!errors) return;
        Object.keys(errors).forEach(function (key) {
            var el = document.getElementById('err-' + key);
            if (el) {
                el.textContent = errors[key];
                el.hidden = false;
            }
        });
    }

    function showMessage(text, isError) {
        messageEl.textContent = text;
        messageEl.className = 'msg ' + (isError ? 'error' : 'success');
        messageEl.hidden = false;
    }

    function hideMessage() {
        messageEl.hidden = true;
        messageEl.textContent = '';
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearFieldErrors();
        hideMessage();

        btn.disabled = true;

        var fd = new FormData(form);

        fetch('../api/login.php', {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    showMessage(data.message || 'Connexion réussie.', false);
                    window.location.href = 'dashboard.php';
                    return;
                }
                if (data.data && data.data.errors) {
                    showFieldErrors(data.data.errors);
                }
                showMessage(data.message || 'Échec de la connexion.', true);
            })
            .catch(function () {
                showMessage('Impossible de contacter le serveur.', true);
            })
            .finally(function () {
                btn.disabled = false;
            });
    });
})();
</script>

</body>
</html>
