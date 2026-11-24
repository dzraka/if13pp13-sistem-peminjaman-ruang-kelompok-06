const searchInput = document.getElementById('booking-search');
const statusFilter = document.getElementById('status-filter');
const bookingRows = [...document.querySelectorAll('#booking-rows tr[data-status]')];
const emptyRow = document.getElementById('empty-row');
const resultCount = document.getElementById('result-count');

function filterBookings() {
    if (!searchInput || !statusFilter || !emptyRow || !resultCount) {
        return;
    }

    const searchTerm = searchInput.value.trim().toLocaleLowerCase();
    const selectedStatus = statusFilter.value;
    let visibleCount = 0;

    bookingRows.forEach((row) => {
        const matchesSearch = row.textContent.toLocaleLowerCase().includes(searchTerm);
        const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
        const isVisible = matchesSearch && matchesStatus;

        row.hidden = !isVisible;
        visibleCount += Number(isVisible);
    });

    emptyRow.hidden = visibleCount > 0;
    resultCount.textContent = `Menampilkan ${visibleCount} pengajuan`;
}

if (searchInput) {
    searchInput.addEventListener('input', filterBookings);
}

if (statusFilter) {
    statusFilter.addEventListener('change', filterBookings);
}
