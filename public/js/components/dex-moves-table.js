import { ref, computed, watch } from 'vue';

import DexPagination from './dex-pagination.js';
import DexTypeLink from './dex-type-link.js';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'dex-moves-table',
    components: {
        DexPagination,
        DexTypeLink,
    },
    directives: {
        tooltip: vTooltip,
    },
    props: {
        moves: {
            type: Array,
            default: () => [],
        },
        versionGroup: {
            // Required fields: identifier, hasMoveDescriptions.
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
        const filteredMoves = computed(function() {
            let results = props.moves;

            const name = props.filterName.toLowerCase();
            if (name) {
                results = results.filter(m => m.name.toLowerCase().includes(name));
            }

            const description = props.filterDescription.toLowerCase();
            if (description) {
                results = results.filter(m => m.description.toLowerCase().includes(description));
            }

            return results;
        });

        const columnCallbackName = m => m.name;
        const columnCallbackType = m => m.type.name;
        const columnCallbackCategory = m => m.category.name;
        const columnCallbackPp = m => m.pp;
        const columnCallbackPower = m => m.power;
        const columnCallbackAccuracy = m => m.accuracy;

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

        const sortedMoves = computed(function() {
            const moves = [...filteredMoves.value];
            if (!sortCallback.value) {
                return moves;
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;
            moves.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return moves;
        });

        const currentPage = ref(1);
        const itemsPerPage = 10;
        const paginatedMoves = computed(function() {
            const start = (currentPage.value - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            return sortedMoves.value.slice(start, end);
        });
        watch(() => props.moves, function() {
            currentPage.value = 1;
        });
        watch(() => props.filterName, function() {
            currentPage.value = 1;
        });
        watch(() => props.filterDescription, function() {
            currentPage.value = 1;
        });

        const powerText = function(move) {
            if (move.power === 0) {
                return '—'; // em dash
            }
            if (move.power === 1) {
                return '*';
            }
            return move.power;
        };
        const accuracyText = function(move) {
            if (move.accuracy === 101) {
                return '—'; // em dash
            }
            return move.accuracy + '%';
        };

        return {
            filteredMoves,
            currentPage,
            itemsPerPage,
            paginatedMoves,
            columnCallbackName,
            columnCallbackType,
            columnCallbackCategory,
            columnCallbackPp,
            columnCallbackPower,
            columnCallbackAccuracy,
            sortColumn,
            sortDirection,
            sortBy,
            powerText,
            accuracyText,
        };
    },
    template: `
        <div>
            <dex-pagination
                v-model:current-page="currentPage"
                :number-of-items="filteredMoves.length"
                :items-per-page="itemsPerPage"
            ></dex-pagination>

            <div class="dex-moves__filters">
                <label class="dex-moves__filter">
                    Filter by move name: <input type="search" name="filterName" :value="filterName" @input="$emit('update:filterName', $event.target.value)" />
                </label>
                <label v-if="versionGroup.hasMoveDescriptions" class="dex-moves__filter">
                    Filter by description: <input type="search" name="filterDescription" :value="filterDescription" @input="$emit('update:filterDescription', $event.target.value)" />
                </label>
            </div>

            <table class="dex-table dex-table--full-width">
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
                            @click="sortBy('type', 'asc', columnCallbackType)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'type' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'type' && sortDirection === 'desc',
                            }"
                        >Type</th>
                        <th scope="col" class="dex-table__header--sortable"
                            @click="sortBy('category', 'asc', columnCallbackCategory)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'category' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'category' && sortDirection === 'desc',
                            }"
                        >Category</th>
                        <th scope="col" class="dex-table--number dex-table__header--sortable"
                            @click="sortBy('pp', 'desc', columnCallbackPp)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'pp' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'pp' && sortDirection === 'desc',
                            }"
                        >PP</th>
                        <th scope="col" class="dex-table--number dex-table__header--sortable"
                            @click="sortBy('power', 'desc', columnCallbackPower)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'power' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'power' && sortDirection === 'desc',
                            }"
                        >Power</th>
                        <th scope="col" class="dex-table--number dex-table__header--sortable"
                            @click="sortBy('accuracy', 'desc', columnCallbackAccuracy)"
                            :class="{
                                'dex-table__header--sorted-asc': sortColumn === 'accuracy' && sortDirection === 'asc',
                                'dex-table__header--sorted-desc': sortColumn === 'accuracy' && sortDirection === 'desc',
                            }"
                        >Accuracy</th>
                        <th v-if="versionGroup.hasMoveDescriptions" scope="col" class="dex-table__move-description">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="move in paginatedMoves" :key="move.identifier">
                        <td>
                            <a :href="'/dex/' + versionGroup.identifier + '/moves/' + move.identifier">
                                {{ move.name }}
                            </a>
                        </td>
                        <td class="dex-table__move-type">
                            <dex-type-link
                                :vg-identifier="versionGroup.identifier"
                                :type="move.type"
                            ></dex-type-link>
                        </td>
                        <td class="dex-table__move-category" v-tooltip="move.category.name">
                            <img :src="'/images/categories/' + move.category.icon" :alt="move.category.name" />
                        </td>
                        <td class="dex-table--number">{{ move.pp }}</td>
                        <td class="dex-table--number">{{ powerText(move) }}</td>
                        <td class="dex-table--number">{{ accuracyText(move) }}</td>
                        <td v-if="versionGroup.hasMoveDescriptions" class="dex-table__move-description">{{ move.description }}</td>
                    </tr>
                </tbody>
            </table>

            <dex-pagination
                v-model:current-page="currentPage"
                :number-of-items="filteredMoves.length"
                :items-per-page="itemsPerPage"
            ></dex-pagination>
        </div>
    `,
};
