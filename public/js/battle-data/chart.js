import { createApp, ref, computed, nextTick } from 'vue';

import { Chart, registerables } from 'chart.js';
import 'moment';
import 'chartjs-adapter-moment';

Chart.register(...registerables);

const app = createApp({
    setup() {
        const isFirstLoadComplete = ref(false);

        const chartTitle = ref('');
        const responseLines = ref([]);
        const locale = ref('');

        const chartData = computed(function() {
            return {
                datasets: responseLines.value.map(l => {
                    return {
                        label: l.label,
                        data: l.data, // This is already in {x: 'YYYY-MM', y: Number} format.
                        borderColor: l.color,
                        fill: false,
                        tension: 0.4,
                    };
                }),
            };
        });

        const chartOptions = computed(function() {
            return {
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'month',
                            tooltipFormat: 'MMMM yyyy', // from moment adapter
                        },
                    },
                    y: {
                        beginAtZero: true,
                    },
                },
                plugins: {
                    title: {
                        display: true,
                        text: chartTitle.value,
                        font: {
                            size: 16,
                        },
                    },
                    tooltip: {
                        mode: 'nearest',
                        intersect: false,
                    },
                },
            };
        });

        let chart = null;
        const renderChart = function() {
            let ctx = document.getElementById('dex-chart__canvas').getContext('2d');
            chart = new Chart(ctx, {
                type: 'line',
                data: chartData.value,
                options: chartOptions.value,
            });
        };

        const loadData = async function() {
            const url = new URL(window.location);
            const encoded = url.searchParams.get('lines');
            const lines = JSON.parse(decodeURIComponent(encoded));

            const response = await fetch('/battle-data/chart', {
                method: 'POST',
                headers: new Headers({
                    'Content-Type': 'application/json'
                }),
                body: JSON.stringify({
                    lines: lines,
                }),
            });
            const json = await response.json();

            isFirstLoadComplete.value = true;

            if (!json.data) {
                return;
            }

            const data = json.data;

            chartTitle.value = data.chartTitle;
            responseLines.value = data.lines;
            locale.value = data.locale;

            document.title = `Porydex - Battle Data - ${chartTitle.value}`;

            await nextTick();
            renderChart();
        };
        loadData();

        return {
            isFirstLoadComplete,
        };
    },
});

app.mount('#app');
