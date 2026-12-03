import 'bootstrap-icons/font/bootstrap-icons.css';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

window.bsiToggleTheme = function () {
    const root = document.documentElement;
    const isDark = root.classList.toggle('dark');
    try {
        localStorage.setItem('bsi-theme', isDark ? 'dark' : 'light');
    } catch (e) {}
};

window.bsiTogglePassword = function (button, inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    const icon = button.querySelector('i');
    if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
};

window.appShell = function () {
    return {
        sidebarOpen: false,
        sidebarCollapsed: false,
        paletteOpen: false,
        paletteQuery: '',
        paletteItems: [],
        paletteActive: 0,
        isDesktop: window.matchMedia('(min-width: 1024px)').matches,

        init() {
            try {
                this.sidebarCollapsed = localStorage.getItem('bsi-sidebar-collapsed') === '1';
            } catch (e) {}
            this.$watch('sidebarCollapsed', (val) => {
                try {
                    localStorage.setItem('bsi-sidebar-collapsed', val ? '1' : '0');
                } catch (e) {}
            });

            // Di HP/tablet sidebar behaves like a drawer: it only opens
            // below lg, and locks body scroll while open so the page
            // behind does not scroll along.
            this.$watch('sidebarOpen', (val) => {
                if (this.isDesktop) return;
                document.body.classList.toggle('overflow-hidden', val);
            });

            // Once the viewport is wide enough the sidebar is always
            // visible, so any leftover drawer state must be cleared.
            const mq = window.matchMedia('(min-width: 1024px)');
            const onBreakpointChange = (e) => {
                this.isDesktop = e.matches;
                if (e.matches && this.sidebarOpen) this.sidebarOpen = false;
            };
            if (mq.addEventListener) mq.addEventListener('change', onBreakpointChange);
            else if (mq.addListener) mq.addListener(onBreakpointChange);

            document.addEventListener('keydown', (e) => {
                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if (this.paletteOpen) this.closePalette();
                    else this.openPalette();
                } else if (e.key === 'Escape') {
                    this.paletteOpen = false;
                    this.closeSidebar();
                }
            });
        },

        closeSidebar() {
            if (this.isDesktop) return;
            this.sidebarOpen = false;
        },

        openPalette() {
            this.paletteItems = Array.from(document.querySelectorAll('#sidebar-drawer a[href]'))
                .map((a) => ({ href: a.getAttribute('href'), label: (a.textContent || '').trim() }))
                .filter((i) => i.href && i.label);
            this.paletteQuery = '';
            this.paletteActive = 0;
            this.paletteOpen = true;
            this.$nextTick(() => {
                if (this.$refs.paletteInput) this.$refs.paletteInput.focus();
            });
        },

        closePalette() {
            this.paletteOpen = false;
        },

        get filteredPaletteItems() {
            const q = this.paletteQuery.trim().toLowerCase();
            const list = q
                ? this.paletteItems.filter((i) => i.label.toLowerCase().includes(q))
                : this.paletteItems;
            if (this.paletteActive >= list.length) this.paletteActive = 0;
            return list;
        },

        paletteMove(dir) {
            const n = this.filteredPaletteItems.length;
            if (!n) return;
            this.paletteActive = (this.paletteActive + dir + n) % n;
        },

        paletteGo(index) {
            const item = this.filteredPaletteItems[index] ?? this.filteredPaletteItems[this.paletteActive];
            if (item && item.href) window.location.href = item.href;
        },

        toggleSidebarCollapse() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
        },
    };
};

Alpine.start();