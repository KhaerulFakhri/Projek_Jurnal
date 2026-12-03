<?php
    $bastData = [
        'Ada' => $totalBastComplete ?? 0,
        'Dalam Proses' => max(0, ($totalBastItems ?? 0) - ($totalBastComplete ?? 0)),
        'Tidak Ada' => 0,
    ];
?>

<div class="reveal grid gap-6 lg:grid-cols-2">
    <div class="card p-6">
        <div class="mb-4 flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-bg text-info-text"><i class="bi bi-graph-up" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('dashboard.trendBulanan')); ?></h3>
        </div>
        <div class="relative" style="height:260px">
            <?php if(!empty($monthlyCounts)): ?>
                <canvas id="chartTrend"></canvas>
            <?php else: ?>
                <div class="empty-state m-0 bg-transparent">
                    <span class="empty-icon"><i class="bi bi-graph-up text-3xl" aria-hidden="true"></i></span>
                    <p class="font-medium text-text-primary"><?php echo e(__('dashboard.belumAdaData')); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card p-6">
        <div class="mb-4 flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-bg text-warning-text"><i class="bi bi-clipboard-check" aria-hidden="true"></i></span>
            <h3 class="font-bold text-text-primary"><?php echo e(__('bast.title')); ?></h3>
            <?php if(($totalBastItems ?? 0) > 0): ?>
                <span class="badge badge-primary ms-auto"><?php echo e($totalBastItems); ?></span>
            <?php endif; ?>
        </div>
        <div class="relative flex items-center justify-center" style="height:260px">
            <?php if(($totalBastItems ?? 0) > 0): ?>
                <canvas id="chartBast"></canvas>
            <?php else: ?>
                <div class="empty-state m-0 bg-transparent">
                    <span class="empty-icon"><i class="bi bi-clipboard-check text-3xl" aria-hidden="true"></i></span>
                    <p class="font-medium text-text-primary"><?php echo e(__('dashboard.belumAdaData')); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const chartColors = () => ({
        text: getComputedStyle(document.documentElement).getPropertyValue('--color-text-muted').trim() || '#6b7280',
        grid: getComputedStyle(document.documentElement).getPropertyValue('--color-border-subtle').trim() || 'rgba(0,0,0,0.06)',
        tooltipBg: getComputedStyle(document.documentElement).getPropertyValue('--color-surface-raised').trim() || '#ffffff',
        tooltipTitle: getComputedStyle(document.documentElement).getPropertyValue('--color-text-primary').trim() || '#111827',
        tooltipBody: getComputedStyle(document.documentElement).getPropertyValue('--color-text-secondary').trim() || '#6b7280',
    });

    let charts = [];
    function destroyCharts() {
        charts.forEach((c) => { if (c) c.destroy(); });
        charts = [];
    }

    function render() {
        if (typeof Chart === 'undefined') { document.addEventListener('DOMContentLoaded', render); return; }
        destroyCharts();
        const c = chartColors();
        Chart.defaults.font.family = "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif";
        Chart.defaults.color = c.text;

        const monthlyData = <?php echo Js::from($monthlyCounts ?? []); ?>;
        const mc = document.getElementById('chartTrend');
        if (mc && Object.keys(monthlyData).length) {
            const isEn = (document.documentElement.lang || '').toLowerCase().startsWith('en');
            const fmt = new Intl.DateTimeFormat(isEn ? 'en-US' : 'id-ID', { month: 'short', year: '2-digit' });
            const now = new Date();
            const series = [];
            for (let i = 11; i >= 0; i--) {
                const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                const key = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
                series.push({ label: fmt.format(d), value: monthlyData[key] || 0 });
            }
            const labels = series.map((s) => s.label);
            const values = series.map((s) => s.value);
            const ctx = mc.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 260);
            grad.addColorStop(0, 'rgba(16,185,129,0.22)');
            grad.addColorStop(1, 'rgba(16,185,129,0)');
            charts.push(new Chart(mc, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: <?php echo json_encode(__('dashboard.totalFormulir'), 15, 512) ?>,
                        data: values,
                        borderColor: '#10b981',
                        backgroundColor: grad,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: getComputedStyle(document.documentElement).getPropertyValue('--color-surface').trim(),
                        pointBorderWidth: 2,
                        borderWidth: 2.5,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: c.tooltipBg,
                            titleColor: c.tooltipTitle,
                            bodyColor: c.tooltipBody,
                            borderColor: c.grid,
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                            callbacks: { label: (ctx) => <?php echo json_encode(__('dashboard.totalFormulir'), 15, 512) ?> + ': ' + ctx.parsed.y },
                        },
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: c.grid } },
                        x: { grid: { display: false }, ticks: { color: c.text } },
                    },
                },
            }));
        }

        const bastData = <?php echo Js::from($bastData); ?>;
        const bc = document.getElementById('chartBast');
        if (bc && Object.keys(bastData).length) {
            const labels = Object.keys(bastData);
            const values = Object.values(bastData);
            const colors = ['#10b981', '#f59e0b', '#d1d5db'];
            charts.push(new Chart(bc, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        borderWidth: 3,
                        borderColor: getComputedStyle(document.documentElement).getPropertyValue('--color-surface').trim(),
                        hoverOffset: 8,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10, color: c.text } },
                    },
                },
            }));
        }
    }

    document.addEventListener('alpine:init', () => {
        window.Alpine.effect(() => {
            const dark = document.documentElement.classList.contains('dark');
            render();
        });
    });

    if (!window.__bsiChartBound) {
        window.__bsiChartBound = true;
        const mo = new MutationObserver(() => render());
        mo.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    }

    if (document.readyState !== 'loading') render();
    else document.addEventListener('DOMContentLoaded', render);
})();
</script>
<?php $__env->stopPush(); ?><?php /**PATH D:\laragon\www\Bank Syariah Indonesia\resources\views/partials/grafik.blade.php ENDPATH**/ ?>