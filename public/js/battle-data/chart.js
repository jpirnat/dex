const { createApp } = Vue;

const app = createApp({
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            chartTitle: '',
            responseLines: [],
            locale: '',
        };
    },
    computed: {
        chartData() {
            return {
                datasets: this.responseLines.map(l => {
                    return {
                        label: l.label,
                        data: l.data, // This is already in {x: 'YYYY-MM', y: Number} format.
                        borderColor: l.color,
                        fill: false,
                        tension: 0.4,
                    }
                }),
            };
        },
        chartOptions() {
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
                        text: this.chartTitle,
                        font: {
                            size: 16,
                        }
                    },
                    tooltip: {
                        mode: 'nearest',
                        intersect: false,
                    },
                },
            };
        },
    },
    async mounted() {
        const url = new URL(window.location);
        const encoded = url.searchParams.get('lines');
        const lines = JSON.parse(decodeURIComponent(encoded));

        const response = await fetch('/battle-data/chart', {
            method: 'POST',
            credentials: 'same-origin',
            headers: new Headers({
                'Content-Type': 'application/json'
            }),
            body: JSON.stringify({
                lines: lines,
            }),
        })
        .then(response => response.json());

        this.loading = false;
        this.isFirstLoadComplete = true;

        if (!response.data) {
            return;
        }

        const data = response.data;

        this.chartTitle = data.chartTitle;
        this.responseLines = data.lines;
        this.locale = data.locale;

        document.title = `Porydex - Battle Data - ${this.chartTitle}`;

        await this.$nextTick();
        this.renderChart();
    },
    methods: {
        renderChart() {
            let ctx = document.getElementById('dex-chart__canvas').getContext('2d');
            this.chart = new Chart(ctx, {
                type: 'line',
                data: this.chartData,
                options: this.chartOptions,
            });
        },
    },
});

app.mount('#app');
