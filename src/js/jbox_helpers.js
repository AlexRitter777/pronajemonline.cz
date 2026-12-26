export function closeModalOnCross(modalWindow = null, id = 'jBox'){
    const modalCloseCross = document.querySelector(`#${id}-overlay .jBox-closeButton svg`);
    modalCloseCross.addEventListener('click', function () {
    modalWindow.destroy();
    })

}

export function closeModalOnButton(modalWindow = null, id = 'jBox'){
    const modalCloseButton = document.querySelector(`#${id} .submit_button_refresh_modal`);
    modalCloseButton.addEventListener('click', function () {
        modalWindow.destroy();
    })

}
