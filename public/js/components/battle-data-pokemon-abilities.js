const { ref, watch } = Vue;

export default {
    name: 'battle-data-pokemon-abilities',
    props: {
        abilities: {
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
        const abilities = ref([]);
        watch(
            () => props.abilities,
            () => abilities.value = [...props.abilities],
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
            abilities.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

        const addChartLine = function(ability) {
            ctx.emit('add-chart-line', {
                type: 'moveset-ability',
                format: props.format,
                rating: props.rating,
                pokemon: props.pokemon,
                ability: ability.identifier,
            });
        };

        return {
            sortColumn,
            sortDirection,
            sortBy,
            abilities,
            addChartLine,
        };
    },
    template: `
        <table class="moveset-usage">
            <caption>Abilities</caption>
            <thead>
                <tr>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('name', 'asc', a => a.name)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                        }"
                    >Ability</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('percent', 'desc', a => a.percent)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'percent' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'percent' && sortDirection === 'desc',
                        }"
                    >%</th>
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('change', 'desc', a => a.change)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'change' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'change' && sortDirection === 'desc',
                        }"
                    >Δ</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="ability in abilities" :key="ability.identifier">
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/abilities/' + ability.identifier">
                            {{ ability.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ ability.percentText }}</td>
                    <td class="dex-table--number chart-link"
                        :class="{
                            'dex-table--percent-plus': ability.change > 0,
                            'dex-table--percent-minus': ability.change < 0,
                        }"
                        @click="addChartLine(ability)"
                    >
                        <div class="chart-link__inner">
                            {{ ability.changeText }}
                            <img class="chart-link__icon" src="/images/porydex/chart-icon.png" />
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    `,
};
