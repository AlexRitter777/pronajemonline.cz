//import classes
import {ModalValidator} from "./Classes/ModalValidator.js";
import {AjaxProcessor} from "./Classes/AjaxProcessor.js";
import {loaderSpinnerModalOff, loaderSpinnerModalOn} from "./loader_spinner";

//Print page
$(document).ready(function (){
    $('#print-button').click(function (e){
        e.preventDefault();
        window.print();
    })
});





//hide and show left sidebar
$(document).ready(function() {

    $(".cross-close svg").click(function (){

        $('.left-side-bar').removeClass('show-sidebar');
        $('.user-items-title').removeClass('show-ul');
        $('#navToggle').removeClass('hide-burger-sidebar');

    })

    $("#navToggle").click(function (){
        $('.left-side-bar').addClass('show-sidebar');
        $('.user-items-title').addClass('show-ul');
        $(this).addClass('hide-burger-sidebar');
    })





})



/**
 * Change password from account settings, modal window is opened by .btn_open_modal in advanced_form.js
 */

$(document).ready(function () {

    $('body').on('click','.modal-change-password', async function (e) {

        e.preventDefault();

        // Remove all previous errors from error area
        $(".errors").remove();

        //Start spinner-loader
        loaderSpinnerModalOn();

        // Inputs validation
        const modalValidator = new ModalValidator(this);

        if (await modalValidator.validate()) {

            const result = await new AjaxProcessor().changeUserPassword(
                $('#password').val(),
                $('#new_password').val(),
                $('#new_password_repeat').val()
            );

            if (!result) {
                modalValidator.getServerErrorMessage();
            } else if (!result.success) {
                modalValidator.insertErrorsArea('modal');
                modalValidator.processValidationResult(result);
            } else {
                //Show message to user about the password has been successfully changed
                $('.change-password-table, .modal-change-password').remove();
                $('.change-password-modal .submit_button_refresh_modal').text('OK');
                $('.change-password-modal').prepend('<p class="info_message">Vaše heslo bylo úspěšně změněno!</p>');
            }
        }

        loaderSpinnerModalOff();

    })

})
