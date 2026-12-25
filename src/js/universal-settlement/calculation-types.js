$(document).ready(function () {

    const typeSelect = $('.select-list-calc-type');

    if (!typeSelect.length) {
        return;
    }

    typeSelect.select2({
        placeholder: "Vyberte ze seznamu",
        minimumResultsForSearch: -1,
    });

    $.ajax({
        type: "GET",
        url: "/ajax/settlements/get-calculation-types",
        dataType: "json",
    })
    .done(function (types) {
        const selectedType = typeSelect.val(); // already rendered as an option when editing

        types.forEach(function (type) {
            if (type !== selectedType) {
                typeSelect.append(new Option(type, type));
            }
        });
    })

})
