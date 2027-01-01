import { ref, computed } from 'vue';

export default {
    name: 'battle-data-pokemon-items',
    props: {
        items: {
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
    },
    emits: ['add-chart-line'],
    setup(props, ctx) {
        const columnCallbackName = i => i.name;
        const columnCallbackPercent = i => i.percent;
        const columnCallbackChange = i => i.change;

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

        const sortedItems = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const items = [...props.items];
            items.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return items;
        });

        const addChartLine = function(item) {
            ctx.emit('add-chart-line', {
                type: 'moveset-item',
                format: props.format,
                rating: props.rating,
                pokemon: props.pokemon,
                item: item.identifier,
            });
        };

        return {
            columnCallbackName,
            columnCallbackPercent,
            columnCallbackChange,
            sortColumn,
            sortDirection,
            sortBy,
            sortedItems,
            addChartLine,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Items</caption>
            <thead>
                <tr>
                    <th></th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Item</th>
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
                <tr v-for="i in sortedItems" :key="i.identifier">
                    <td>
                        <img v-if="i.icon" class="dex-item-icon--small" :src="'/images/items/' + i.icon" />
                    </td>
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/items/' + i.identifier">
                            {{ i.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ i.percentText }}</td>
                    <td class="dex-table--number chart-link"
                        :class="{
                            'dex-table--percent-plus': i.change > 0,
                            'dex-table--percent-minus': i.change < 0,
                        }"
                        @click="addChartLine(i)"
                    >
                        <div class="chart-link__inner">
                            {{ i.changeText }}
                            <img class="chart-link__icon" src="/images/porydex/chart-icon.png" />
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    `,
};
