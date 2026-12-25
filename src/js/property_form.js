/**
 * Person lists (landlord, tenant, admin, elsupplier) in the property form.
 * Unlike the settlement forms, the submitted value is the record id, not the name.
 */
$(document).ready(function() {

    const modalTitles = {
        landlord: 'Nový pronajímatel',
        tenant: 'Nový nájemník',
        admin: 'Nový správce',
        elsupplier: 'Nový dodavatel elektřiny',
    };

    Object.keys(modalTitles).forEach(function (entity) {

        const $select = $(`.select-${entity}-list`);

        $select.select2({
            ajax: {
                url: `/ajax/${entity}s/get-list`,
                dataType: 'json',
                delay: 250,
                type: "GET",
                data: function (term) {
                    return {
                        term: term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true,
            },
            minimumInputLength: 1,
            allowClear: true,
            language: {
                inputTooShort: function() {
                    return 'Zadejte alespoň jeden symbol';
                },
                removeAllItems: function(){
                    return "Odstraňte všechny položky"
                }
            },
            placeholder: "Vyberte ze seznamu",
        });

        // "New" button next to the search field, the modal itself is handled in advanced_form.js
        $select.on('select2:open', function () {
            const $search = $(`[aria-controls='select2-${this.id}-results']`);

            if (!$search.next().length) {
                $('<button>', {
                    type: 'button',
                    class: 'btn_open_modal',
                    text: 'Nový',
                    'data-item': entity,
                    'data-title': modalTitles[entity],
                }).on('click', function () {
                    // Closing removes the button from the page, let the click reach the modal handler first
                    setTimeout(() => $select.select2('close'));
                }).insertAfter($search);
            }
        });

        // Choose the person just saved in the modal
        $(document).on('entity:created', function (e, createdEntity, record) {
            if (createdEntity !== entity) {
                return;
            }

            $select.empty().append(new Option(record[`${entity}Name`], record[`${entity}ID`], true, true)).trigger('change');
        });

    })

})
