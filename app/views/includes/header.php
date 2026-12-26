
<header class="header">
    <div class="header-inner">

        <div class="header-logo">
            <?= $logo; ?>
        </div>
        <div class="header-right">
            <div class="header-login" x-data="{user_menu_open: false}">
                <span class="user_welcome">Ahoj,&nbsp</span><a href="" @click.prevent.stop="user_menu_open = !user_menu_open"  class="user_name"><?= htmlspecialchars($_SESSION['username']); ?>.</a>
                <div x-show="user_menu_open" x-cloak @click.outside="user_menu_open = false" class="header-user-menu">
                    <a class="login_link" href="settings"><i class="fa-solid fa-gear"></i> Nastavení</a>
                    <button type="submit" form="logout-form" class="login_link logout-button"><i class="fa-solid fa-arrow-right-from-bracket"></i> Odhlásit se</button>
                </div>
            </div>
        </div>
        <button class="burger" type="button" id="navToggle">
            <span class="burger__item">Menu</span>
        </button>




    </div>
    <form id="logout-form" method="post" action="/logout"></form>
</header>