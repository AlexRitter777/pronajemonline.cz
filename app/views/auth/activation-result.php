<div id="opacity">
    <div class="main">
        <div class="login-header">
            <h3>Dokončení registrace</h3>
        </div>

        <div class="register-message">
            <?php if ($isActivated): ?>
                <p class="info_message">Gratulujeme! Váš účet byl úspěšně aktivován.</p>
                <a href="login" class="resend">Přihlásit se</a>
            <?php else: ?>
                <p class="info_message">Aktivační odkaz není platný nebo jeho platnost vypršela.</p>
                <a href="registration" class="resend">Registrovat se znovu</a>
            <?php endif; ?>
        </div>
    </div>
</div>
