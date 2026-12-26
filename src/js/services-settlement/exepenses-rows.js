const MAX_ROWS = 15;

$(document).ready(function () {

    initSelect($('.select-list'));

    const searchParams = new URLSearchParams(window.location.search);

    fillAllExpensesLists($('.costs_added_after').length, searchParams);

    const wrapper = $(".add_input_fields");
    const addButton = $(".add_input_fields_button");

    toggleAddButton();

    addButton.on('click', function (e) {
        e.preventDefault();

        const number = rows().length + 1;

        if (number > MAX_ROWS) {
            return;
        }

        wrapper.append(rowTemplate(number));

        const select = $('#test' + number);
        select.load('/ajax/settlements/get-services-options-list?type=' + encodeURIComponent(searchParams.get('type') ?? ''));
        initSelect(select);
        toggleAddButton();
    });

    wrapper.on('click', '.remove_field', function (e) {
        e.preventDefault();

        $(this).closest('.add_field').remove();

        renumberRows();
        toggleAddButton();
    });

    function rows() {
        return wrapper.children('.add_field');
    }

    function toggleAddButton() {
        addButton.css('display', rows().length < MAX_ROWS ? '' : 'none');
    }

    // Validator finds the fields by row number, so the numbers must have no gaps
    function renumberRows() {
        rows().each(function (index) {
            const number = index + 1;
            const row = $(this);
            const select = row.find('[name="pausalniNaklad[]"]');

            if (select.attr('id') === 'test' + number) {
                return;
            }

            select.select2('destroy');

            row.attr('id', number);
            select.attr('id', 'test' + number);
            row.find('[name="servicesCost[]"]').attr('id', 'servicesCost' + number);

            initSelect(select);
        });
    }

});

function initSelect(select) {
    select.select2({
        tags: true, //custom names
        placeholder: "Vyberte ze seznamu nebo napište vlastní",
        sorter: data => data.sort((a, b) => a.text.localeCompare(b.text)) //sort ABC
    });
}

function rowTemplate(number) {
    return `
        <div class="add_field" id="${number}">
            <select name="pausalniNaklad[]" class="select-list" id="test${number}" style="width: 55%"></select>
            <input type="number" class="right-field" name="servicesCost[]" id="servicesCost${number}" step="any" placeholder="Zadejte částku" />
            <a href="#" class="remove_field">
                <svg class="icon_minus">
                    <use xlink:href="#minus"></use>
                </svg>
                <span class="icon_title">Odebrat</span>
            </a>
        </div>`;
}

function fillAllExpensesLists(len, searchParams) {

    $.ajax({
        type: "GET",
        url: '/ajax/settlements/get-services-list',
        dataType: "json",
        encode: true,
        data: {type: searchParams.get('type')}
    })
    .done(function (data) {
        let countServices = data.length;
        for (let i=0; i<=len; i++){
            for (let j=0; j<countServices; j++){
                if (data[j] !== $('#test' + (i + 1)).val()){
                    $('#test' + (i + 1)).append(
                        '<option value="' + data[j] + '">' + data[j] + '</option>');
                }
            }
        }
    })

}

