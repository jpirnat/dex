import { ref, computed, watch } from 'vue';

import DexPagination from './dex-pagination.js';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'dex-abilities-table',
    components: {
        DexPagination,
    },
    directives: {
        tooltip: vTooltip,
    },
    props: {
        abilities: {
            type: Array,
            default: () => [],
        },
        versionGroup: {
            // Required fields: identifier.
            type: Object,
            default: () => ({}),
        },
        filterName: {
            type: String,
            default: '',
        },
        filterDescription: {
            type: String,
            default: '',
        },
    },
    emits: ['update:filterName', 'update:filterDescription'],
    setup(props) {
        const filteredAbilities = computed(function() {
            let results = props.abilities;

            const name = props.filterName.toLowerCase();
            if (name) {
                results = results.filter(a => a.name.toLowerCase().includes(name));
            }

            const description = props.filterDescription.toLowerCase();
            if (description) {
                results = results.filter(a => a.description.toLowerCase().includes(description));
            }

            return results;
        });

        const columnCallbackName = a => a.name;

        const sortColumn = ref('name');
        const sortDirection = ref('asc');
        const sortCallback = ref(columnCallbackName);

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

            const abilities = [...filteredAbilities.value];
            abilities.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return abilities;
        });

        const currentPage = ref(1);
        const itemsPerPage = 10;
        const paginatedAbilities = computed(function() {
            const start = (currentPage.value - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            return sortedAbilities.value.slice(start, end);
        });
        watch(() => props.abilities, function() {
            currentPage.value = 1;
        });
        watch(() => props.filterName, function() {
            currentPage.value = 1;
        });
        watch(() => props.filterDescription, function() {
            currentPage.value = 1;
        });

        return {
            filteredAbilities,
            currentPage,
            itemsPerPage,
            paginatedAbilities,
            columnCallbackName,
            sortColumn,
            sortDirection,
            sortBy,
        };
    },
    template: `
        <div>
            <dex-pagination
                v-model:current-page="currentPage"
                :number-of-items="filteredAbilities.length"
                :items-per-page="itemsPerPage"
            ></dex-pagination>

            <div class="dex-abilities__filters">
                <label class="dex-abilities__filter">
                    Filter by ability name: <input type="search" name="filterName" :value="filterName" @input="$emit('update:filterName', $event.target.value)" />
                </label>
                <label class="dex-abilities__filter">
                    Filter by description: <input type="search" name="filterDescription" :value="filterDescription" @input="$emit('update:filterDescription', $event.target.value)" />
                </label>
            </div>

            <table class="dex-table dex-table--full-width">
                <thead>
                    <tr>
                        <th scope="col" class="dex-table__ability-name dex-table__header--sortable"
                            @click="sortBy('name', 'asc', columnCallbackName)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'name' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'name' && sortDirection === 'desc',
                            }"
                        >Name</th>
                        <th scope="col" class="dex-table__ability-description">Description</th>
                        <th scope="col" class="dex-table__ability-pokemon">Pokémon</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="ability in paginatedAbilities" :key="ability.identifier">
                        <th scope="row" class="dex-table__ability-name">
                            <a :href="'/dex/' + versionGroup.identifier + '/abilities/' + ability.identifier">
                                {{ ability.name }}
                            </a>
                        </th>
                        <td class="dex-table__ability-description">{{ ability.description }}</td>
                        <td class="dex-table__ability-pokemon">
                            <a v-for="p in ability.pokemon" :key="p.identifier" class="dex-pokemon-icon-link" :href="'/dex/' + versionGroup.identifier + '/pokemon/' + p.identifier">
                                <img class="dex-pokemon-icon" :src="'/images/pokemon/icons/' + p.icon" :alt="p.name" v-tooltip="p.name" />
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>

            <dex-pagination
                v-model:current-page="currentPage"
                :number-of-items="filteredAbilities.length"
                :items-per-page="itemsPerPage"
            ></dex-pagination>
        </div>
    `,
};
