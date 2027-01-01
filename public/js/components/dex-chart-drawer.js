import { ref, computed, watch, nextTick } from 'vue';

import { Chart, registerables } from 'chart.js';
import 'moment';
import 'chartjs-adapter-moment';

Chart.register(...registerables);

export default {
    name: 'dex-chart-drawer',
    props: {
        ratings: {
            type: Array,
            default: () => [],
        },
    },
    setup(props) {
        const isVisible = ref(false);
        const isLoading = ref(true);

        const responseLines = ref([]);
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

        const chartTitle = ref('Loading...');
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
            if (chart) {
                chart.destroy();
            }

            let ctx = document.getElementById('dex-chart__canvas').getContext('2d');
            chart = new Chart(ctx, {
                type: 'line',
                data: chartData.value,
                options: chartOptions.value,
            });
        };

        const lines = ref([]);
        const chartUrl = computed(function() {
            const encoded = encodeURIComponent(JSON.stringify(lines.value))
            return `/battle-data/chart?lines=${encoded}`;
        });

        const addingAnotherLine = ref(false);
        const seeingAllRatings = ref(false);
        const addLine = function(line) {
            if (addingAnotherLine.value) {
                lines.value.push(line);

                return;
            }

            lines.value = [line];
        };
        const addAnotherLine = function() {
            addingAnotherLine.value = true;
            seeingAllRatings.value = false;
            isVisible.value = false;
        };
        const seeAllRatings = function() {
            if (lines.value.length !== 1) {
                return;
            }

            const oldLine = lines.value[0];
            lines.value = [];
            props.ratings.forEach(r => {
                const newLine = Object.assign({}, oldLine);
                newLine.rating = r;
                lines.value.push(newLine);
            });

            seeingAllRatings.value = true;
        };
        const closeAndClear = function() {
            addingAnotherLine.value = false;
            seeingAllRatings.value = false;
            isVisible.value = false;
        };

        const locale = ref('en');

        watch(
            lines,
            async () => {
                isVisible.value = true;

                isLoading.value = true;
                const response = await fetch('/battle-data/chart', {
                    method: 'POST',
                    headers: new Headers({
                        'Content-Type': 'application/json',
                    }),
                    body: JSON.stringify({
                        lines: lines.value,
                    }),
                });
                const json = await response.json();

                isLoading.value = false;

                if (!json.data) {
                    return;
                }

                const data = json.data;

                chartTitle.value = data.chartTitle;
                responseLines.value = data.lines;
                locale.value = data.locale;

                await nextTick();
                renderChart();
            },
            { deep: 1 },
        );

        return {
            addLine, // Used externally.
            isVisible,
            isLoading,
            chartUrl,
            addAnotherLine,
            seeingAllRatings,
            seeAllRatings,
            responseLines,
            closeAndClear,
        };
    },
    template: `
        <div v-show="isVisible">
            <div class="dex-drawer__content">
                <div v-if="isLoading" class="dex-loader-container">
                    <div class="dex-loader"></div>
                </div>
                <template v-if="!isLoading">
                    <div class="dex-chart__container">
                        <canvas id="dex-chart__canvas"></canvas>
                    </div>
                    <div class="buttons-control">
                        <a :href="chartUrl" target="_blank">Save this chart</a>
                    </div>
                    <div class="buttons-control">
                        <button role="button" @click="addAnotherLine" v-if="!seeingAllRatings"
                            style="margin-right: 10px;"
                        >
                            Add Another Line
                        </button>
                        <button role="button" @click="seeAllRatings" v-if="responseLines.length === 1"
                        >
                            See This at All Rating Levels
                        </button>
                        <div class="space"></div>
                    </div>
                    <div class="buttons-control">
                        <button role="button" @click="closeAndClear">Close and Clear Chart</button>
                    </div>
                </template>
            </div>
            <div class="dex-drawer__overlay" @click="closeAndClear"></div>
        </div>
    `,
};
