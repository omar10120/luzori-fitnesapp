<script>
$(function () {
    $(document).on('click', '.appt-expand-all', function () {
        $('#apptAccordion .collapse, tbody .collapse').collapse('show');
    });
    $(document).on('click', '.appt-collapse-all', function () {
        $('#apptAccordion .collapse, tbody .collapse').collapse('hide');
    });
});
</script>
