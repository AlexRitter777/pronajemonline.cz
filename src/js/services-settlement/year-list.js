$(document).ready(function() {
    const yearSelect = $('.select-list-rent-date-year');

    if (!yearSelect.length) {
        return;
    }

    yearSelect.select2({
        placeholder: "Zvolte rok",
        minimumResultsForSearch: -1,
    });

    $.ajax({
        type: "GET",
        url: "/ajax/settlements/get-years-list",
        dataType: "json",
        encode: true,
    })
    .done(function (years) {
        const selectedYear = yearSelect.val(); // already rendered as an option when editing

        years.forEach(function (year) {
            if (String(year) !== selectedYear) {
                yearSelect.append(new Option(year, year));
            }
        });
    })

})
