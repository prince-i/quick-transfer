/**
 * Shared Active Files Sidenav controller for index.php and sender.php.
 */
window.initHistorySidenav = function (onFileSelect) {
    const historyList = document.getElementById('history-list');
    const sidenavEl = document.getElementById('history-sidenav');
    if (!historyList || !sidenavEl) return;

    let historyInterval = null;
    let activeFiles = [];

    function formatBytes(bytes, decimals = 2) {
        if (!+bytes) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
    }

    function stopHistoryTimer() {
        if (historyInterval) {
            clearInterval(historyInterval);
            historyInterval = null;
        }
    }

    function renderHistory() {
        historyList.innerHTML = '';

        if (activeFiles.length === 0) {
            historyList.innerHTML = '<li class="collection-item center-align" style="padding: 30px; background: transparent; border: none; justify-content: center; flex-direction: column;"><i class="material-icons" style="font-size: 40px; color: var(--glass-border);">folder_open</i><span class="grey-text" style="margin-top: 8px;">No active files found.</span></li>';
            return;
        }

        activeFiles.forEach(f => {
            const minutes = Math.floor(f.timeLeft / 60);
            const seconds = f.timeLeft % 60;
            const timeStr = `${minutes}m ${seconds}s`;
            const badgeClass = f.timeLeft < 60 ? 'countdown-badge danger' : 'countdown-badge';

            const li = document.createElement('li');
            li.className = 'collection-item waves-effect';
            li.innerHTML = `
                <div style="display: flex; align-items: center; overflow: hidden; margin-right: 10px;">
                    <i class="material-icons" style="font-size: 24px; color: var(--accent-cyan); margin-right: 12px; flex-shrink: 0;">insert_drive_file</i>
                    <div style="overflow: hidden;">
                        <span class="history-title" title="${f.name}">${f.name}</span>
                        <span class="history-meta">${formatBytes(f.size)}</span>
                    </div>
                </div>
                <div class="${badgeClass}">
                    <i class="material-icons left" style="font-size: 16px; margin-right: 5px;">timer</i> ${timeStr}
                </div>
            `;

            li.onclick = () => {
                const instance = M.Sidenav.getInstance(sidenavEl);
                if (instance) instance.close();
                if (typeof onFileSelect === 'function') {
                    onFileSelect(f);
                }
            };

            historyList.appendChild(li);
        });
    }

    function tickHistory() {
        let needsFilter = false;
        activeFiles.forEach(f => {
            f.timeLeft--;
            if (f.timeLeft < 0) needsFilter = true;
        });

        if (needsFilter) {
            activeFiles = activeFiles.filter(f => f.timeLeft > 0);
        }
        renderHistory();
    }

    function fetchHistory() {
        $.getJSON('history.php', function (data) {
            if (data.success) {
                activeFiles = data.files;
                renderHistory();

                stopHistoryTimer();
                historyInterval = setInterval(tickHistory, 1000);
            }
        });
    }

    $('.sidenav').sidenav({
        onOpenStart: fetchHistory,
        onCloseEnd: stopHistoryTimer
    });
};
