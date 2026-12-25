
/*------------------------------Reload page-------------------------------*/

$(document).ready(function() {
  $('#btn_clear').click(function (e){
      window.location.href = window.location.href;

  })
})

/*------ Focusing the cursor on the search field when opening select2 lists ---------*/

$(document).on('select2:open', () => {
    document.querySelector('.select2-search__field').focus();
});




/*-------------------------User account table rows click------------------*/

$(document).ready(function () {

    $(".row-click").click(function (){

          window.location = $(this).data("href");

    })


})


/*------------------------------- Delete Item from list-------------------------------*/

    // $(document).ready(function (){
    //
    //     let hrefId;
    //
    //     $(".item_delete_button-1").click(function (e){
    //
    //         e.stopPropagation();//stop event propagation to parents DOM elements
    //         //console.log('Clicked!'); debugging
    //         hrefId = $(this).parent().parent().data('href');
    //         //console.log(hrefId);
    //
    //         var xpos = $(this).offset().left-130; // make function, move css to user.css
    //         var ypos = $(this).offset().top;
    //         var DelConf =  $(this).data('del');
    //         $(DelConf).css('top',ypos);
    //         $(DelConf).css('left',xpos);
    //         $(DelConf).fadeIn();
    //
    //     })
    //
    //         $(window).on("click", function(){
    //             $('.modal_del_confirmation').fadeOut();
    //         })
    //
    //         $('.modal_del_confirmation').on('click', function (e){
    //             e.stopPropagation();
    //         })
    //
    //         $('.modal_cancel_btn').on('click', function (){
    //             $('.modal_del_confirmation').fadeOut();
    //         })
    //
    //         $('.modal_confirm_btn').on('click', function (e){
    //             let id = hrefId.substring(hrefId.indexOf("=") + 1);
    //             //console.log(id);
    //             let fullPath = $(this).data('href') + id;
    //             //console.log(fullPath);
    //             window.location = fullPath;
    //
    //         })
    //
    //         //for forms with token
    //         $('form[class=item_delete_form]').on('submit', function (e){
    //             e.preventDefault();
    //             let id = hrefId.substring(hrefId.indexOf("=") + 1);
    //             let controller = getControllerName();
    //             let entity =  getEntity();
    //             let form = this;
    //             let $form = $(form);
    //             $form.attr('action', `admin/${controller}/delete?${entity}=${id}`).off('submit').submit();
    //         })
    //
    //         function getControllerName(){
    //             let url = window.location.pathname;
    //             return url.match(/\/([^\/]+)\/?$/)[1]
    //         }
    //
    //         function getEntity(){
    //             let match = hrefId.match(/(\?|&)([^=]+)=/);
    //             return match ? match[2] : null;
    //         }
    //
    //
    // })


/*-------------------------------Item modal window delete confirmation------------------------*/
//
// $(document).ready(function (){
//
//     const dict = [];
//     dict['tenant'] = 'nájemníka';
//     dict['landlord'] = 'pronajímatele';
//     dict['admin'] = 'správce';
//     dict['property'] = 'nemovitost';
//     dict['elsupplier'] = 'Dodavatele elektřiny';
//
//
//
//     $('#profile-delete').click(function (e){
//         e.preventDefault();
//         let delPath = $(this).data('href');
//         let itemName = $(this).data('item');
//         let name = $(`#${itemName}-profile-name`).html();
//         let modalConf = new jBox(
//             'Confirm',{
//                 title: `Smazat ${dict[itemName]}`,
//                 content: `Opravdu chcete smazat ${dict[itemName]}:<br> ${name}?`,
//                 confirmButton: 'Smazat!',
//                 cancelButton: 'Storno',
//                 closeOnClick: 'overlay',
//                 closeOnEsc: true,
//                 draggable: 'title',
//                 confirm: function (){
//                     window.location = delPath;
//                 }
//             }
//         );
//         modalConf.open();
//
//     })
//
//
// })

/*----------------------------------------Blog thumbnail upload ---------------------------------------------*/

$(function(){

    let image = $('#postImageOutput');
    let errorMessage = $('#postImageError');
    let imageNameWrapper = $('#postImageName');
    let removeImageButton = $('#removePostImage');
    let imageInput = $('#postImage');

    const maxImageSize = 6 * 1024 * 1024; //6 Mb

    if(image.attr('src')) {
        image.attr('style', 'display: block;');
        removeImageButton.attr('style', 'display: block;');
    }

    $('body').on('change', '#postImage', function (e){

        const file = e.target.files[0];
        errorMessage.empty();

        if(file) {

            if(!file.type.startsWith('image/')) {
                removeImage();
                errorMessage.append('Formát souboru není podporován');
            } else if(file.size > maxImageSize) {
                removeImage();
                errorMessage.append(`Velikost souboru nesmí přesáhnout ${maxImageSize/1024/1024} Mb`);
            }else{
                image.attr('style', 'display: block;').attr('src', URL.createObjectURL(event.target.files[0]));
                imageNameWrapper.prepend(`<p>${event.target.files[0].name}</p>`);
                removeImageButton.attr('style', 'display: block;');
            }

        } else {
            image.removeAttr('src').attr('style', 'display: none;');
            removeImageButton.attr('style', 'display: none;');
            $('#postImageName p').remove();
        }
    })
    $('body').on('click', '#removePostImage', function (e){
        e.preventDefault();
        e.stopPropagation();
        removeImage();
        errorMessage.empty();
        $('#oldPostImage').val('');

    })

    function removeImage(){
        imageInput.val('');
        image.removeAttr('src').attr('style', 'display: none;');
        removeImageButton.attr('style', 'display: none;');
        $('#postImageName p').remove();
    }

})






