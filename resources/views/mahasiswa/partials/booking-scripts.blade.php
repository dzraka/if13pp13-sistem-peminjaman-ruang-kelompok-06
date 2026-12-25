<script>
    (() => {
        const form = document.querySelector('[data-booking-form]');
        const startDateInput = form.elements.start_date;
        const endDateInput = form.elements.end_date;
        const startTimeInput = form.elements.start_time;
        const endTimeInput = form.elements.end_time;

        const validateDateRange = () => {
            endDateInput.min = startDateInput.value;
            endDateInput.setCustomValidity(
                startDateInput.value && endDateInput.value < startDateInput.value
                    ? 'Tanggal selesai harus sama atau setelah tanggal mulai.'
                    : '',
            );
        };

        const validateTimeOrder = () => {
            const sameDate = startDateInput.value === endDateInput.value;
            const hasBothTimes = startTimeInput.value && endTimeInput.value;
            endTimeInput.setCustomValidity(
                sameDate && hasBothTimes && endTimeInput.value <= startTimeInput.value
                    ? 'Waktu selesai harus setelah waktu mulai.'
                    : '',
            );
        };

        startDateInput.addEventListener('input', validateDateRange);
        endDateInput.addEventListener('input', validateDateRange);
        startDateInput.addEventListener('change', validateDateRange);
        endDateInput.addEventListener('change', validateDateRange);
        [startTimeInput, endTimeInput].forEach((input) => {
            input.addEventListener('input', validateTimeOrder);
            input.addEventListener('change', validateTimeOrder);
        });

        validateDateRange();
        validateTimeOrder();
    })();
</script>
