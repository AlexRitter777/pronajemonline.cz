
// Focus the search field when any select2 list opens
$(document).on('select2:open', () => {
    document.querySelector('.select2-search__field')?.focus();
});
