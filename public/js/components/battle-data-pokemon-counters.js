import { ref, computed } from 'vue';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'battle-data-pokemon-counters',
    directives: {
        tooltip: vTooltip,
    },
    props: {
        counters: {
            type: Array,
            default: () => [],
        },
        month: {
            type: String,
            default: '',
        },
        format: {
            type: String,
            default: '',
        },
        rating: {
            type: Number,
            default: 0,
        },
        pokemon: { // name, not identifier!!!
            type: String,
            default: '',
        },
    },
    setup(props) {
        const columnCallbackName = c => c.name;
        const columnCallbackScore = c => c.score;
        const columnCallbackPercent = c => c.percent;
        const columnCallbackStandardDeviation = c => c.standardDeviation;
        const columnCallbackPercentKnockedOut = c => c.percentKnockedOut;
        const columnCallbackPercentSwitchedOut = c => c.percentSwitchedOut;

        const sortColumn = ref('percent');
        const sortDirection = ref('desc');
        const sortCallback = ref(columnCallbackPercent);

        const sortBy = function(columnName, defaultDirection, columnCallback) {
            if (sortColumn.value !== columnName) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = columnName;
                sortDirection.value = defaultDirection;
                sortCallback.value = columnCallback;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }
        };

        const sortedCounters = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const counters = [...props.counters];
            counters.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return counters;
        });

        return {
            columnCallbackName,
            columnCallbackScore,
            columnCallbackPercent,
            columnCallbackStandardDeviation,
            columnCallbackPercentKnockedOut,
            columnCallbackPercentSwitchedOut,
            sortColumn,
            sortDirection,
            sortBy,
            sortedCounters,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Checks and Counters</caption>
            <thead>
                <tr>
                    <th></th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Counter</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('score', 'desc', columnCallbackScore)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'score' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'score' && sortDirection === 'desc',
                        }"
                        v-tooltip="'The counter\\\'s numeric score, weighted to remove bias towards low-probability matchups (% - 4σ)'"
                    >
                        <abbr class="dex--tooltip">Score</abbr>
                    </th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', columnCallbackPercent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                        v-tooltip="'The percent of encounters where ' + pokemon + ' was knocked out or switched out'"
                    >
                        <abbr class="dex--tooltip">%</abbr>
                    </th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('standardDeviation', 'desc', columnCallbackStandardDeviation)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'standardDeviation' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'standardDeviation' && sortDirection === 'desc',
                        }"
                        v-tooltip="'The standard deviation of the percent of encounters where ' + pokemon + ' was knocked out or switched out'"
                    >
                        <abbr class="dex--tooltip">σ</abbr>
                    </th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percentKnockedOut', 'desc', columnCallbackPercentKnockedOut)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percentKnockedOut' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percentKnockedOut' && sortDirection === 'desc',
                        }"
                    >% KOed</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percentSwitchedOut', 'desc', columnCallbackPercentSwitchedOut)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percentSwitchedOut' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percentSwitchedOut' && sortDirection === 'desc',
                        }"
                    >% switched out</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="c in sortedCounters" :key="c.identifier">
                    <td class="dex-table__pokemon-icon">
                        <img v-if="c.icon" class="dex-pokemon-icon" :src="'/images/pokemon/icons/' + c.icon" alt="" />
                    </td>
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/pokemon/' + c.identifier">
                            {{ c.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ c.scoreText }}</td>
                    <td class="dex-table--number">{{ c.percentText }}</td>
                    <td class="dex-table--number">{{ c.standardDeviationText }}</td>
                    <td class="dex-table--number">{{ c.percentKnockedOutText }}</td>
                    <td class="dex-table--number">{{ c.percentSwitchedOutText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
