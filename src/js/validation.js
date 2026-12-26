import {Validator} from "./classes/Validator.js";

$(document).ready(function (){

    $('.calculation-form, .login-form, .register-form, .reset-password-form, .new-password-form').on('submit', async function (e) {
        e.preventDefault();

        loaderSpinnerOn();

        $(".errors").remove();

        const validator = new Validator();

        var form = this;

        var $form = $(form);

        const name = $form.attr("name");

        await validator.ajaxValidation(name, $form);

        loaderSpinnerOff();

    })


    $('.resend-form').on('submit', loaderSpinnerOn);

    // Load the page again to drop everything entered in the form:
    // "Vymazat" leaves a new form empty, "Obnovit" returns a copy to the values of the original
    $('#btn_clear, #btn_restore').on('click', function () {
        window.location.href = window.location.href;
    });

})

//loader spinner on/off functions
function loaderSpinnerOn(){
    $('#opacity').addClass('opacity');
    $('.loader-wrapper').removeAttr('style');
    $('.btn-calc-submit').attr('disabled', 'disabled');
}

function loaderSpinnerOff(){
    $('#opacity').removeClass('opacity');
    $('.loader-wrapper').attr('style', 'display:none;');
    $('.btn-calc-submit').removeAttr('disabled');
}