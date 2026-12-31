const { ref, watch } = Vue;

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
        const teraTypes = ref([]);
        watch(
            () => props.teraTypes,
            () => teraTypes.value = [...props.teraTypes],
            { immediate: true },
        );

        const sortColumn = ref('');
        const sortDirection = ref('');
        const sortBy = function(columnName, defaultDirection, sortValueCallback) {
            if (sortColumn.value !== columnName) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = columnName;
                sortDirection.value = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            // Do the sort.
            teraTypes.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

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
            sortColumn,
            sortDirection,
            sortBy,
            teraTypes,
            addChartLine,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Tera Types</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', t => t.name)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Type</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', t => t.percent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                    >%</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('change', 'desc', t => t.change)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'change' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'change' && sortDirection === 'desc',
                        }"
                    >Δ</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="type in teraTypes" :key="type.identifier">
                    <td class="dex-table__pokemon-icon">
                        <dex-type-link 
                            :vg-identifier="versionGroup"
                            :type="type"
                        ></dex-type-link>
                    </td>
                    <td class="dex-table--number">{{ type.percentText }}</td>
                    <td class="dex-table--number chart-link"
                        :class="{
                            'dex-table--percent-plus': type.change > 0,
                            'dex-table--percent-minus': type.change < 0,
                        }"
                        @click="addChartLine(type)"
                    >
                        <div class="chart-link__inner">
                            {{ type.changeText }}
                            <img class="chart-link__icon" src="/images/porydex/chart-icon.png" />
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    `,
};
