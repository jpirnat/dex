const { ref, watch } = Vue;

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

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
        const teammates = ref([]);
        watch(
            () => props.teammates,
            () => teammates.value = [...props.teammates],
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
            teammates.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

        return {
            sortColumn,
            sortDirection,
            sortBy,
            teammates,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Teammates</caption>
            <thead>
                <tr>
                    <th></th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', t => t.name)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Teammate</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', t => t.percent)"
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
                <tr v-for="teammate in teammates" :key="teammate.identifier">
                    <td class="dex-table__pokemon-icon">
                        <img v-if="teammate.icon" class="dex-pokemon-icon" :src="'/images/pokemon/icons/' + teammate.icon" alt="" />
                    </td>
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/pokemon/' + teammate.identifier">
                            {{ teammate.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ teammate.percentText }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
