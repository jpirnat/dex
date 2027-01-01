import { ref, computed } from 'vue';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'battle-data-pokemon-teammates',
    directives: {
        tooltip: vTooltip,
    },
    props: {
        teammates: {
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
        const columnCallbackName = t => t.name;
        const columnCallbackPercent = t => t.percent;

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

        const sortedTeammates = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const teammates = [...props.teammates];
            teammates.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return teammates;
        });

        return {
            columnCallbackName,
            columnCallbackPercent,
            sortColumn,
            sortDirection,
            sortBy,
            sortedTeammates,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Teammates</caption>
            <thead>
                <tr>
                    <th></th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', columnCallbackName)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Teammate</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', columnCallbackPercent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                        v-tooltip="'X% of teams that use ' + pokemon + ' also use this Pokémon.'"
                    >
                        <abbr class="dex--tooltip">%</abbr>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="t in sortedTeammates" :key="t.identifier">
                    <td class="dex-table__pokemon-icon">
                        <img v-if="t.icon" class="dex-pokemon-icon" :src="'/images/pokemon/icons/' + t.icon" alt="" />
                    </td>
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/pokemon/' + t.identifier">
                            {{ t.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ t.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
