// Toggle between ANO/NE, connect the first row
const MAX_FIELDS = 3; // including the first field

$(document).ready(function () {

    initSelection($('.coefficient_field').length);

    const container = $('.coefficient');
    const coefficientDiv = $('<div class = "add_coefficient"><div class = "add_coefficient_field" ><input type = "number" class = "coefficient_field" id = "coefficientValue1" name = "coefficientValue[]" step = "any" placeholder = "Zadejte koeficient"/><br/></div><a href="#" class="add_coefficient_button"><svg class="icon_plus"><use xlink: href = "#plus"></use></svg><span class="icon_title">Přidat koeficient</span></a></div>');

    toggleAddButton();

    $('#ano_coefficient').on('change', function () {
        container.append(coefficientDiv);
        toggleAddButton();
    });

    $('#ne_coefficient').on('change', function () {
        $('.add_coefficient').remove(); // Remove coefficient fields when "NE" is selected
    });

    container.on('click', '.add_coefficient_button', function (e) {
        e.preventDefault();

        const number = fields().length + 1;

        if (number > MAX_FIELDS) {
            return;
        }

        $('.add_coefficient_field').append(rowTemplate(number));
        toggleAddButton();
    });

    container.on('click', '.remove_coefficients', function (e) {
        e.preventDefault();

        $(this).closest('.coefficient_added_field').remove();

        renumberFields();
        toggleAddButton();
    });

    function fields() {
        return container.find('[name="coefficientValue[]"]');
    }

    function toggleAddButton() {
        $('.add_coefficient_button').css('display', fields().length < MAX_FIELDS ? '' : 'none');
    }

    // Validator finds the fields by number, so the numbers must have no gaps
    function renumberFields() {
        fields().each(function (index) {
            const number = index + 1;

            $(this).attr('id', 'coefficientValue' + number);
            $(this).parent('.coefficient_added_field').attr('id', number);
        });
    }

});

function rowTemplate(number) {
    return `
        <div class="coefficient_added_field" id="${number}">
            <input type="number" class="coefficient_field" id="coefficientValue${number}" name="coefficientValue[]" step="any" placeholder="Zadejte koeficient" />
            <a href="#" class="remove_coefficients">
                <svg class="icon_minus">
                    <use xlink:href="#minus"></use>
                </svg>
                <span class="icon_title">Odebrat</span>
            </a>
        </div>`;
}

function initSelection(lenCoefficientAll){
    if (lenCoefficientAll !== 0) {
        $('#ano_coefficient').prop('checked', true);
    } else {
        $('#ne_coefficient').prop('checked', true);
    }
}
