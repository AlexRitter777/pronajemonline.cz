<div id="modal-opacity">

    <div class="user-header user-header-modal">
        <h3>Vyplňte údaje</h3>
    </div>

    <div class="central-bar">
        <form method="post" class='modal_window_form entity-modal-form' name="elsupplier" data-type="modal" action="">
            <table class="tenants-modal" border="0">

                <tr class="row-1">
                    <td class="col-1">Název*</td>
                    <td class="col-2"><input class="input-profile input-profile-modal" type="text" id="elsupplier_name" data-lang="Název dodavatele elektřiny"></td>
                </tr>
                <tr class="">
                    <td class="col-1">Informace</td>
                    <td class="col-2"><input class="input-profile input-profile-modal" type="text" name="" id="elsupplier_add_info" data-lang="Informace"></td>
                </tr>

            </table>

            <div class="errors_field user_errors_field modal_errors_field"></div>

            <div class="modal_buttons">
                <input type="submit" class="form-btn btn-submit" id="new-elsupplier" value="Uložit">
                <input type="button" class="form-btn btn-reset submit_button_refresh_modal" value="Zrušit">
            </div>
        </form>

        <div style="display: none;" class="loader-wrapper loader-wrapper_modal">
            <div class="loader loader_modal"></div>
        </div>

    </div>

</div>