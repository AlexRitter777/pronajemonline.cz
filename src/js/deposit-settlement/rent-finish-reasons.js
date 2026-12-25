$(document).ready(function () {

    const reasonSelect = $('.select-list-rent_finish_reason');

    if (!reasonSelect.length) {
        return;
    }

    reasonSelect.select2({
        placeholder: "Vyberte ze seznamu",
        minimumResultsForSearch: -1,
    });

    $.ajax({
        type: "GET",
        url: "/ajax/settlements/get-rent-finish-reasons",
        dataType: "json",
    })
    .done(function (reasons) {
        const selectedReason = reasonSelect.val(); // already rendered as an option when editing

        reasons.forEach(function (reason) {
            if (reason !== selectedReason) {
                reasonSelect.append(new Option(reason, reason));
            }
        });
    })

})
