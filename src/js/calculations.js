//import classes
import {ModalBox} from "./Classes/ModalBox.js";
import {ModalValidator} from "./Classes/ModalValidator.js";
import {DatabaseWrapper} from "./Classes/DatabaseWrapper.js";
import {AjaxProcessor} from "./Classes/AjaxProcessor.js";
import {loaderSpinnerModalOff, loaderSpinnerModalOn} from "./loader_spinner";

//global variable for modal window object
let modalWindow;
//global variable for form name => template name
let entity;
//global variable for calculation id
let calcId;
//global variable for calculation type
let calcType;




//Print page
$(document).ready(function (){
    $('#print-button').click(function (e){
        e.preventDefault();
        window.print();
    })
});





//Save calculation as ...
$(document).ready(function () {

    /**
     *  New jBox modal window with a form
     */
    $('body').on('click', '.btn_open_modal_save_as', async function (e) {
        e.preventDefault();
        // Add possibility saving modal window in local storage!!!

        //Get entity (form name) name, modal window title and uniq calculation id from button data attributes
        entity = $(this).data('item');
        let title = $(this).data('title');
        calcId = $(this).data('id');
        calcType = $(this).data('type');


        //Get modal window template
        const modalBox = new ModalBox();
        let content = await modalBox.getTemplate(entity);

        //Make and open new modal window with JBox
        modalWindow = new jBox(
            'Modal', {
                title: title,
                content: content,
                closeOnEsc: false,
                closeOnClick: false,
                draggable: 'title',
                //id: entity,
            }
        );
        modalWindow.setWidth(450);
        modalWindow.open();

    })

    /**

     * 1. Ajax inputs validation
     * 2. Ajax save in database
     */
    $('body').on('click','.save-calc', async function (e) {

        e.preventDefault();

        // Remove all previous errors from error area
        $(".errors").remove();

        //Start spinner-loader
        loaderSpinnerModalOn();

        /*
         * 1. Inputs validation
         */
        const modalValidator = new ModalValidator(this);
        //modalValidator.getData();//debugging
        modalValidator.addData('calculation_type', calcType);// send also calc. type for calc name existing validation
        let validationResult = await modalValidator.validate();
        //console.log('validationResult: ' + validationResult);//Debugging

        /*
         * 2. Save data to database if validation was success
         */
        if(validationResult){

            const databaseWrapper = new DatabaseWrapper(this);
            databaseWrapper.addData('calculation_id', calcId);
            databaseWrapper.addData('calculation_type', calcType);
            //databaseWrapper.getData(); //debugging
            let newRecord =  await databaseWrapper.saveToDatabase();
            //console.log(newRecord); //debugging
            if(newRecord){

                //Close Modal JBox window
                modalWindow.close();
                modalWindow.destroy();
                window.location.replace(cutGetRequest() + '?calculation_id=' + newRecord);
            }

        }
        //Stop loader-spinner after record was created
        loaderSpinnerModalOff();
    })

})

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

//cut GET request from url
function cutGetRequest(){
    let url =  window.location.href;
    if (url.includes('?')){
        return url.split('?')[0];
    }
    return url;
}





