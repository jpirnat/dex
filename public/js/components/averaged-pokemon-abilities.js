import { ref, computed } from 'vue';

export default {
    name: 'averaged-pokemon-abilities',
    props: {
        abilities: {
            type: Array,
            default: () => [],
        },
    },
    setup(props) {
        const columnCallbackName = a => a.name;
        const columnCallbackPercent = a => a.percent;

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

        const sortedAbilities = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const abilities = [...props.abilities];
            abilities.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return abilities;
        });

        return {
            columnCallbackName,
            columnCallbackPercent,
            sortColumn,
            sortDirection,
            sortBy,
            sortedAbilities,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Abilities</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Ability</th>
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
                <tr v-for="a in sortedAbilities" :key="a.identifier">
                    <td>{{ a.name }}</td>
                    <td class="dex-table--number">{{ a.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
