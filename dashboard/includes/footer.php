        </div> <!-- End dashboard-inner -->
    </main> <!-- End dashboard-content -->
</div> <!-- End dashboard-wrapper -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('dashboardSidebar');
    const content = document.querySelector('.dashboard-content');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('active');
        });

        // Close menu when clicking on content (mobile overlay effect)
        if (content) {
            content.addEventListener('click', function() {
                if (sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            });
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (sidebar.classList.contains('active')) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }

    // Notifications Logic
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationCount = document.getElementById('notificationCount');
    const notificationList = document.getElementById('notificationList');
    const markAllReadBtn = document.getElementById('markAllRead');

    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('active');
            if (notificationDropdown.classList.contains('active')) {
                fetchNotifications();
            }
        });

        document.addEventListener('click', function(e) {
            if (!notificationDropdown.contains(e.target) && !notificationBtn.contains(e.target)) {
                notificationDropdown.classList.remove('active');
            }
        });

        markAllReadBtn.addEventListener('click', function() {
            markAsRead(0);
        });
    }

    async function fetchNotifications() {
        try {
            const response = await fetch('<?= APP_URL ?>/api/notifications/list.php');
            const result = await response.json();
            
            if (result.success) {
                renderNotifications(result.data.notifications);
                updateBadge(result.data.unread_count);
            }
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }

    function renderNotifications(notifications) {
        if (!notifications || notifications.length === 0) {
            notificationList.innerHTML = '<div class="notification-empty">No notifications yet</div>';
            return;
        }

        notificationList.innerHTML = notifications.map(notif => `
            <div class="notification-item ${notif.is_read == 0 ? 'unread' : ''}" onclick="markAsRead(${notif.id})">
                <div class="notif-title">${notif.title}</div>
                <div class="notif-msg">${notif.message}</div>
                <div class="notif-time">${formatTime(notif.created_at)}</div>
            </div>
        `).join('');
    }

    function updateBadge(count) {
        if (count > 0) {
            notificationCount.textContent = count > 99 ? '99+' : count;
            notificationCount.style.display = 'block';
        } else {
            notificationCount.style.display = 'none';
        }
    }

    async function markAsRead(id) {
        try {
            const formData = new FormData();
            formData.append('id', id);
            
            const response = await fetch('<?= APP_URL ?>/api/notifications/read.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            if (result.success) {
                if (id === 0) {
                    notificationDropdown.classList.remove('active');
                }
                fetchNotifications();
            }
        } catch (error) {
            console.error('Error marking as read:', error);
        }
    }

    function formatTime(dateStr) {
        const date = new Date(dateStr);
        const now = new Date();
        const diff = Math.floor((now - date) / 1000);

        if (diff < 60) return 'Just now';
        if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
        if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
        return date.toLocaleDateString();
    }

    // Initial fetch for badge
    fetchNotifications();
    // Poll every 60 seconds
    setInterval(fetchNotifications, 60000);
});
</script>
</body>
</html>
