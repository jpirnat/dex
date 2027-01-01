import { ref, computed } from 'vue';

export default {
    name: 'averaged-pokemon-items',
    props: {
        items: {
            type: Array,
            default: () => [],
        },
    },
    setup(props) {
        const columnCallbackName = i => i.name;
        const columnCallbackPercent = i => i.percent;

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

        return {
            columnCallbackName,
            columnCallbackPercent,
            sortColumn,
            sortDirection,
            sortBy,
            sortedItems,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Items</caption>
            <thead>
                <tr>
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
                </tr>
            </thead>
            <tbody>
                <tr v-for="i in sortedItems" :key="i.identifier">
                    <td>{{ i.name }}</td>
                    <td class="dex-table--number">{{ i.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
