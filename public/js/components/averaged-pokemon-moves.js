import { ref, computed } from 'vue';

export default {
    name: 'averaged-pokemon-moves',
    props: {
        moves: {
            type: Array,
            default: () => [],
        },
    },
    setup(props) {
        const columnCallbackName = m => m.name;
        const columnCallbackPercent = m => m.percent;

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

        const sortedMoves = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const moves = [...props.moves];
            moves.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return moves;
        });

        return {
            columnCallbackName,
            columnCallbackPercent,
            sortColumn,
            sortDirection,
            sortBy,
            sortedMoves,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Moves</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Move</th>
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
                <tr v-for="m in sortedMoves" :key="m.identifier">
                    <td>{{ m.name }}</td>
                    <td class="dex-table--number">{{ m.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
