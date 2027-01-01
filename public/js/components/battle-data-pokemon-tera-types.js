import { ref, computed } from 'vue';

import DexTypeLink from './dex-type-link.js';

export default {
    name: 'battle-data-pokemon-tera-types',
    components: {
        DexTypeLink,
    },
    props: {
        teraTypes: {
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
        pokemon: {
            type: String,
            default: '',
        },
        versionGroup: {
            type: String,
            default: '',
        },
    },
    emits: ['add-chart-line'],
    setup(props, ctx) {
        const columnCallbackName = t => t.name;
        const columnCallbackPercent = t => t.percent;
        const columnCallbackChange = t => t.change;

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

        const sortedTeraTypes = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const teraTypes = [...props.teraTypes];
            teraTypes.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return teraTypes;
        });

        const addChartLine = function(type) {
            ctx.emit('add-chart-line', {
                type: 'moveset-tera',
                format: props.format,
                rating: props.rating,
                pokemon: props.pokemon,
                tera: type.identifier,
            });
        };

        return {
            columnCallbackName,
            columnCallbackPercent,
            columnCallbackChange,
            sortColumn,
            sortDirection,
            sortBy,
            sortedTeraTypes,
            addChartLine,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Tera Types</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Type</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', columnCallbackPercent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                    >%</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('change', 'desc', columnCallbackChange)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'change' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'change' && sortDirection === 'desc',
                        }"
                    >Δ</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="t in sortedTeraTypes" :key="t.identifier">
                    <td class="dex-table__pokemon-icon">
                        <dex-type-link 
                            :vg-identifier="versionGroup"
                            :type="t"
                        ></dex-type-link>
                    </td>
                    <td class="dex-table--number">{{ t.percentText }}</td>
                    <td class="dex-table--number chart-link"
                        :class="{
                            'dex-table--percent-plus': t.change > 0,
                            'dex-table--percent-minus': t.change < 0,
                        }"
                        @click="addChartLine(type)"
                    >
                        <div class="chart-link__inner">
                            {{ t.changeText }}
                            <img class="chart-link__icon" src="/images/porydex/chart-icon.png" />
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    `,
};
