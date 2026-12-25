const MAX_ROWS = 10;

$(document).ready(function () {

    const wrapper = $('.add_input_fields_deposit_items');

    if (!wrapper.length) {
        return;
    }

    const addButton = $('.add_input_fields_deposit_items_button');
    let items = [];

    wrapper.find('.select-list-deposit').each(function () {
        initSelect($(this));
    });
    toggleAddButton();

    $.ajax({
        type: "GET",
        url: "/ajax/settlements/get-deposit-items",
        dataType: "json",
    })
    .done(function (data) {
        items = data;
        wrapper.find('.select-list-deposit').each(function () {
            fillSelect($(this));
        });
    })

    addButton.on('click', function (e) {
        e.preventDefault();

        const number = rows().length + 1;

        if (number > MAX_ROWS) {
            return;
        }

        wrapper.append(rowTemplate(number));

        const select = $('#load_php_deposit_items' + number);
        fillSelect(select);
        initSelect(select);
        toggleAddButton();
    });

    wrapper.on('click', '.remove_field', function (e) {
        e.preventDefault();

        const row = $(this).closest('.add_deposit_added_field');
        row.next('.deposit_append').remove();
        row.remove();

        renumberRows();
        toggleAddButton();
    });

    wrapper.on('change', '.select-list-deposit', function () {
        const row = $(this).closest('.add_deposit_added_field');

        row.next('.deposit_append').html(detailsTemplate(row.attr('id'), hasPeriod($(this).val())));
        toggleAddButton();
    });

    function rows() {
        return wrapper.children('.add_deposit_added_field');
    }

    function fillSelect(select) {
        const selectedItem = select.val(); // already rendered as an option when editing

        items.forEach(function (item) {
            if (item !== selectedItem) {
                select.append(new Option(item, item));
            }
        });
    }

    // A new row can be added once the last one has its item selected
    function toggleAddButton() {
        const lastItem = rows().last().find('.select-list-deposit').val();

        addButton.css('display', lastItem && rows().length < MAX_ROWS ? '' : 'none');
    }

    // Validator finds the fields by row number, so the numbers must have no gaps
    function renumberRows() {
        rows().each(function (index) {
            const number = index + 1;
            const row = $(this);
            const details = row.next('.deposit_append');
            const select = row.find('.select-list-deposit');

            if (row.attr('id') === String(number)) {
                return;
            }

            select.select2('destroy');

            row.attr('id', number);
            select.attr('id', 'load_php_deposit_items' + number);
            row.find('[name="depositItemsPrice[]"]').attr('id', 'deposit_items_price' + number);
            details.attr('id', 'deposit_append' + number);
            details.find('[name="itemsStartDate[]"]').attr('id', 'itemsStartDate' + number);
            details.find('[name="itemsFinishDate[]"]').attr('id', 'itemsFinishDate' + number);
            details.find('[name="damageDesc[]"]').attr('id', 'damageDesc' + number);

            initSelect(select);
        });
    }

});

function initSelect(select) {
    select.select2({
        placeholder: "Vyberte ze seznamu",
    });
}

// "Přeplatek ..." and "Nedoplatek ..." have a period, everything else has a description
function hasPeriod(item) {
    return /^(přeplatek|nedoplatek)/i.test(item);
}

function rowTemplate(number) {
    return `
        <div class="add_deposit_added_field" id="${number}">
            <select name="depositItems[]" class="select-list-deposit" id="load_php_deposit_items${number}" style="width: 55%">
                <option value=""></option>
            </select>
            <input type="number" class="right-field" name="depositItemsPrice[]" id="deposit_items_price${number}" step="any" placeholder="Zadejte částku" />
            <a href="#" class="remove_field">
                <svg class="icon_minus">
                    <use xlink:href="#minus"></use>
                </svg>
                <span class="icon_title">Odebrat</span>
            </a>
        </div>
        <div class="deposit_append" id="deposit_append${number}"></div>`;
}

// Both blocks are always present, so that every row submits all its fields
function detailsTemplate(number, withPeriod) {
    const hidden = 'style="display: none"';

    return `
        <div class="dates_append" ${withPeriod ? '' : hidden}>
            <label class="label_text">za období</label>
            <input type="date" name="itemsStartDate[]" class="field-deposit" id="itemsStartDate${number}" />
            <input type="date" name="itemsFinishDate[]" class="field-deposit" id="itemsFinishDate${number}" />
        </div>
        <div class="description_append" ${withPeriod ? hidden : ''}>
            <label class="label_text">Popis</label>
            <input type="text" name="damageDesc[]" class="description_field" id="damageDesc${number}" placeholder="Zadejte popis" />
        </div>
        <div class="border"></div>`;
}
