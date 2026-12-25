<script>
    (() => {
        const roomCatalog = @json($roomCatalog);
        const roomsByName = new Map(roomCatalog.map((room) => [room.name, room]));
        const dateControl = document.querySelector('[data-room-date]');
        const dateLabel = document.getElementById('room-schedule-date-label');

        const timeToMinutes = (time) => {
            const [hours, minutes] = String(time || '00:00').split(':').map(Number);
            return (hours * 60) + minutes;
        };

        const formatHour = (hour) => `${String(hour).padStart(2, '0')}:00`;
        const getWeekday = (date) => new Date(`${date}T12:00:00`).toLocaleDateString('id-ID', { weekday: 'long' });
        const formatDate = (date) => new Date(`${date}T12:00:00`).toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

        const schedulesForDate = (room, date) => room.schedules.flatMap((schedule) => {
            if (!schedule.date_iso) {
                if (schedule.day.toLocaleLowerCase() !== getWeekday(date).toLocaleLowerCase()) {
                    return [];
                }

                return [{
                    schedule,
                    start: timeToMinutes(schedule.start),
                    end: timeToMinutes(schedule.end),
                }];
            }

            const startDate = schedule.date_iso;
            const endDate = schedule.date_end_iso || startDate;
            if (date < startDate || date > endDate) {
                return [];
            }

            return [{
                schedule,
                start: date === startDate ? timeToMinutes(schedule.start) : 0,
                end: date === endDate ? timeToMinutes(schedule.end) : 24 * 60,
            }];
        });

        const getSlotDetails = (schedules, slotStart, slotEnd) => {
            const events = schedules.filter((item) => item.start < slotEnd && item.end > slotStart);
            const occupiedRanges = events
                .map((item) => ({
                    start: Math.max(item.start, slotStart),
                    end: Math.min(item.end, slotEnd),
                }))
                .sort((first, second) => first.start - second.start);
            let occupiedMinutes = 0;
            let occupiedUntil = slotStart;

            occupiedRanges.forEach((range) => {
                const start = Math.max(range.start, occupiedUntil);
                if (range.end > start) {
                    occupiedMinutes += range.end - start;
                    occupiedUntil = range.end;
                }
            });

            const availableMinutes = Math.max(0, (slotEnd - slotStart) - occupiedMinutes);
            const statuses = new Set(events.map((item) => item.schedule.status));
            const status = events.length === 0
                ? 'available'
                : availableMinutes > 0
                    ? 'partial'
                    : statuses.has('approved')
                        ? 'approved'
                        : statuses.has('pending')
                            ? 'pending'
                            : 'class';

            return { availableMinutes, status };
        };

        const getStatusLabel = (status, availableMinutes) => {
            if (status === 'partial') {
                return `Tersedia sebagian, ${availableMinutes} menit`;
            }

            return {
                available: 'Tersedia',
                approved: 'Dipinjam',
                pending: 'Menunggu persetujuan',
                class: 'Kelas reguler',
            }[status];
        };

        const updateGrid = () => {
            const selectedDate = dateControl.value;
            dateLabel.textContent = formatDate(selectedDate);

            document.querySelectorAll('[data-room-row]').forEach((row) => {
                const selectedRoom = roomsByName.get(row.dataset.scheduleRoom);
                if (!selectedRoom) {
                    return;
                }

                const schedules = schedulesForDate(selectedRoom, selectedDate);
                row.querySelectorAll('[data-room-hour]').forEach((link) => {
                    const hour = Number(link.dataset.hour);
                    const details = getSlotDetails(schedules, hour * 60, (hour + 1) * 60);
                    const label = getStatusLabel(details.status, details.availableMinutes);

                    link.className = `room-hour-slot room-hour-slot-link is-${details.status}`;
                    link.title = `${selectedRoom.name}, ${formatHour(hour)}: ${label}`;
                    link.setAttribute('aria-label', link.title);
                });
            });

            document.querySelectorAll('[data-room-schedule-link]').forEach((link) => {
                const url = new URL(link.dataset.scheduleUrl, window.location.href);
                url.searchParams.set('date', selectedDate);
                if (link.dataset.hour) {
                    url.searchParams.set('hour', link.dataset.hour);
                }
                link.href = url.toString();
            });

            const url = new URL(window.location.href);
            url.searchParams.set('date', selectedDate);
            window.history.replaceState(null, '', url);
        };

        dateControl.addEventListener('change', updateGrid);
        document.querySelectorAll('[data-change-room-date]').forEach((button) => {
            button.addEventListener('click', () => {
                const date = new Date(`${dateControl.value}T12:00:00`);
                date.setDate(date.getDate() + Number(button.dataset.changeRoomDate));
                dateControl.value = [
                    date.getFullYear(),
                    String(date.getMonth() + 1).padStart(2, '0'),
                    String(date.getDate()).padStart(2, '0'),
                ].join('-');
                updateGrid();
            });
        });

        updateGrid();
    })();
</script>
