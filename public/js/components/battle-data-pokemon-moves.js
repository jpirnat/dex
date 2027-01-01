import { ref, computed } from 'vue';

import DexTypeLink from './dex-type-link.js';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'battle-data-pokemon-moves',
    components: {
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
        versionGroup: {
            type: String,
            default: '',
        },
        fieldSize: {
            type: Number,
            default: 1,
        },
    },
    emits: ['add-chart-line'],
    setup(props, ctx) {
        const columnCallbackName = m => m.name;
        const columnCallbackPercent = m => m.percent;
        const columnCallbackChange = m => m.change;
        const columnCallbackType = m => m.type.name;
        const columnCallbackCategory = m => m.category.name;
        const columnCallbackPp = m => m.pp;
        const columnCallbackPower = m => m.power;
        const columnCallbackAccuracy = m => m.accuracy;
        const columnCallbackPriority = m => m.priority;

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

        const showPriority = computed(function() {
            return props.moves.some(m => m.priority !== 0);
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

        const addChartLine = function(move) {
            ctx.emit('add-chart-line', {
                type: 'moveset-move',
                format: props.format,
                rating: props.rating,
                pokemon: props.pokemon,
                move: move.identifier,
            });
        };

        return {
            columnCallbackName,
            columnCallbackPercent,
            columnCallbackChange,
            columnCallbackType,
            columnCallbackCategory,
            columnCallbackPp,
            columnCallbackPower,
            columnCallbackAccuracy,
            columnCallbackPriority,
            sortColumn,
            sortDirection,
            sortBy,
            sortedMoves,
            showPriority,
            addChartLine,
            powerText,
            accuracyText,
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
                    <th scope="col" class="dex-table__header--sortable"
                        @click="sortBy('change', 'desc', columnCallbackChange)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'change' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'change' && sortDirection === 'desc',
                        }"
                    >Δ</th>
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
                    <th scope="col" class="dex-table--number dex-table__header--sortable" v-if="showPriority"
                        @click="sortBy('priority', 'desc', columnCallbackPriority)"
                        :class="{
                            'dex-table__header--sorted-asc': sortColumn === 'priority' && sortDirection === 'asc',
                            'dex-table__header--sorted-desc': sortColumn === 'priority' && sortDirection === 'desc',
                        }"
                    >Priority</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="m in sortedMoves" :key="m.identifier" :class="{
                    'stats-pokemon-move--hits-multiple': fieldSize > 1 && m.hitsMultiplePokemon,
                }">
                    <td>
                        <a class="dex-link" :href="'/battle-data/' + month + '/' + format + '/' + rating + '/moves/' + m.identifier">
                            {{ m.name }}
                        </a>
                    </td>
                    <td class="dex-table--number">{{ m.percentText }}</td>
                    <td class="dex-table--number chart-link"
                        :class="{
                            'dex-table--percent-plus': m.change > 0,
                            'dex-table--percent-minus': m.change < 0,
                        }"
                        @click="addChartLine(m)"
                    >
                        <div class="chart-link__inner">
                            {{ m.changeText }}
                            <img class="chart-link__icon" src="/images/porydex/chart-icon.png" />
                        </div>
                    </td>
                    <td class="dex-table__move-type">
                        <dex-type-link
                            :vg-identifier="versionGroup"
                            :type="m.type"
                        ></dex-type-link>
                    </td>
                    <td class="dex-table__move-category" v-tooltip="m.category.name">
                        <img :src="'/images/categories/' + m.category.icon" :alt="m.category.name" />
                    </td>
                    <td class="dex-table--number">{{ m.pp }}</td>
                    <td class="dex-table--number">{{ powerText(m) }}</td>
                    <td class="dex-table--number">{{ accuracyText(m) }}</td>
                    <td class="dex-table--number" v-if="showPriority">{{ m.priority }}</td>
                </tr>
            </tbody>
        </table>
    `,
};
