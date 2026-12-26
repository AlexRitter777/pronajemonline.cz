<div class="user-header">
    <h3>Nastavení uživatele</h3>
</div>

<div class="table-container entity-table">

    <form method="post" name="settings" action="settings/update" data-type="classic">
        <table class="tenants" border="0">

            <tr class="">
                <td class="col-1">Email/Login</td>
                <td class="col-2" id="user_email"><?= htmlspecialchars($userEmail); ?></td>
            </tr>

            <tr class="">
                <td class="col-1">Heslo</td>
                <td class="col-2">
                    <button type="button" data-item="change_password" data-title="Změnit heslo" class="submit_button change_password btn_open_modal">Změnit heslo</button>
                </td>
            </tr>

            <tr class="">
                <td class="col-1">
                    <label for="user_name">Jméno uživatele*</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['user_name']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="user_name"
                        id="user_name"
                        maxlength="25"
                        value="<?= htmlspecialchars($old['user_name'] ?? $userName); ?>"
                    >
                </td>
            </tr>

        </table>
        <?= $tokenInput; ?>

        <div class="errors_field errors_field_table">
            <?=componet('errors', [
                'errors' => $errors,
            ]);?>
        </div>

        <div class="submit_button_div">
            <input type="submit" class="form-btn btn-submit" value="Uložit">
            <a class="form-btn btn-reset" href="dashboard">Zpět</a>
        </div>
    </form>

</div>

<template id="change_password-modal">
    <?php include APP . '/views/modal-templates/change_password.php'; ?>
</template>
