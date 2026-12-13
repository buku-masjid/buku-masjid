@push('scripts')
<script>
(function () {
    function togglePeriodHeader(collapseEl, expanded) {
        var header = collapseEl.previousElementSibling;
        if (!header || !header.classList.contains('accordion-header')) {
            return;
        }
        /* header.classList.toggle('border-bottom', expanded); */
        header.classList.toggle('period-header-open', expanded);
    }

    document.addEventListener('show.bs.collapse', function (event) {
        if (event.target.classList.contains('period-collapse')) {
            togglePeriodHeader(event.target, true);
        }
    });

    document.addEventListener('hide.bs.collapse', function (event) {
        if (event.target.classList.contains('period-collapse')) {
            togglePeriodHeader(event.target, false);
        }
    });
})();
</script>
@endpush
