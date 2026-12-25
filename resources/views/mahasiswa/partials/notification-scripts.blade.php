<script>
    (() => {
        const notifications = document.getElementById('student-notifications');
        const notificationCount = document.querySelector('[data-notification-count]');

        notifications.addEventListener('click', (event) => {
            const button = event.target.closest('[data-mark-read]');
            const item = button?.closest('[data-notification]');
            if (!item || item.dataset.unread !== 'true') {
                return;
            }

            item.dataset.unread = 'false';
            button.remove();
            notificationCount.textContent = String(Math.max(0, Number(notificationCount.textContent) - 1));
        });

        document.querySelector('[data-mark-all-read]').addEventListener('click', () => {
            notifications.querySelectorAll('[data-notification][data-unread="true"]').forEach((item) => {
                item.dataset.unread = 'false';
                item.querySelector('[data-mark-read]')?.remove();
            });
            notificationCount.textContent = '0';
        });
    })();
</script>
