const MAX_ROWS = 5;

$(document).ready(function () {

    $('.select-list-meters').select2({
        placeholder: "Vyberte ze seznamu",
        minimumResultsForSearch: -1,
        sorter: data => data.sort((a, b) => a.text.localeCompare(b.text))
    });

    fillAllMetersLists($('.meters_added_after').length);

    const wrapper = $(".add_meters"); // Container for all meters fields
    const addButton = $(".add_meters_button"); // Button to add new meter fields

    toggleAddButton();

    addButton.on('click', function (e) {
        e.preventDefault();

        const number = rows().length + 1;

        if (number > MAX_ROWS) {
            return;
        }

        wrapper.append(rowTemplate(number));

        const select = $('#load_php_meters' + number);
        select.load('/ajax/settlements/get-meter-types-options');
        initSelect(select);
        toggleAddButton();
    });

    wrapper.on('click', '.remove_meters', function (e) {
        e.preventDefault();

        $(this).closest('.add_meters_added_field').remove();

        renumberRows();
        toggleAddButton();
    });

    function rows() {
        return wrapper.children('.add_meters_added_field');
    }

    function toggleAddButton() {
        addButton.css('display', rows().length < MAX_ROWS ? '' : 'none');
    }

    // Validator finds the fields by row number, so the numbers must have no gaps
    function renumberRows() {
        rows().each(function (index) {
            const number = index + 1;
            const row = $(this);
            const select = row.find('[name="appMeters[]"]');

            if (select.attr('id') === 'load_php_meters' + number) {
                return;
            }

            select.select2('destroy');

            row.attr('id', number);
            select.attr('id', 'load_php_meters' + number);
            row.find('[name="initialValue[]"]').attr('id', 'initialValue' + number);
            row.find('[name="endValue[]"]').attr('id', 'endValue' + number);
            row.find('[name="meterNumber[]"]').attr('id', 'meterNumber' + number);

            initSelect(select);
        });
    }

});

function initSelect(select) {
    select.select2({
        placeholder: "Vyberte ze seznamu",
        sorter: data => data.sort((a, b) => a.text.localeCompare(b.text))
    });
}

function rowTemplate(number) {
    return `
        <div class="add_meters_added_field" id="${number}">
            <select name="appMeters[]" id="load_php_meters${number}" style="width: 21%"></select>
            <input type="number" class="field right-field" name="initialValue[]" id="initialValue${number}" step="any" placeholder="Počáteční stav" style="width: 16%" />
            <input type="number" class="field last-field" name="endValue[]" id="endValue${number}" step="any" placeholder="Konečný stav" style="width: 16%" />
            <input type="text" class="field last-field" name="meterNumber[]" id="meterNumber${number}" placeholder="Číslo měřidla" style="width: 27%" />
            <a href="#" class="remove_meters">
                <svg class="icon_minus">
                    <use xlink:href="#minus"></use>
                </svg>
                <span class="icon_title">Odebrat</span>
            </a>
        </div>`;
}

function fillAllMetersLists(lenMeters) {

    $.ajax({
        type: "GET",
        url: '/ajax/settlements/get-meter-types',
        dataType: "json",
        encode: true,
    })
    .done(function (data) {
        const countMeters = data.length;
        for (let i=0; i<=lenMeters; i++){
            for (let j=0; j<countMeters; j++){
                if (data[j] !== $('#load_php_meters' + (i + 1)).val()){
                    $('#load_php_meters' + (i + 1)).append(
                        '<option value="' + data[j] + '">' + data[j] + '</option>');
                }
            }
        }
    });
}

