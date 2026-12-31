export default {
    name: 'averaged-pokemon-items',
    props: {
        items: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            sortColumn: '',
            sortDirection: '',
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Items</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', a => a.name)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Item</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', a => a.percent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                    >%</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in items" :key="item.identifier">
                    <td>{{ item.name }}</td>
                    <td class="dex-table--number">{{ item.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
    methods: {
        sortBy(columnName, defaultDirection, sortValueCallback) {
            if (this.sortColumn !== columnName) {
                // If we're not already sorted by this column, sort in its default direction.
                this.sortColumn = columnName;
                this.sortDirection = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            }

            const modifier = this.sortDirection === 'asc' ? 1 : -1;

            // Do the sort.
            this.items.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },
    },
};
