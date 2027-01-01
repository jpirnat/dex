import { ref, computed, watch } from 'vue';

import DexTypeLink from './dex-type-link.js';
import DexPokemonMethodMoves from './dex-pokemon-method-moves.js';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

export default {
    name: 'dex-pokemon-moves',
    components: {
        DexTypeLink,
        DexPokemonMethodMoves,
    },
    directives: {
        tooltip: vTooltip,
    },
    props: {
        versionGroup: {
            // Required fields: identifier, generationId, hasMoveDescriptions.
            type: Object,
            default: () => ({}),
        },
        pokemon: {
            // Required fields: identifier, name.
            type: Object,
            default: () => ({}),
        },
        types: {
            // Required fields: identifier, icon, name.
            type: Array,
            default: () => [],
        },
        categories: {
            // Required fields: identifier, icon, name.
            type: Array,
            default: () => [],
        },
        versionGroups: {
            // Required fields: identifier, generationId, name, versions.
            type: Array,
            default: () => [],
        },
        methods: {
            // Required fields: identifier, name, moves.
            type: Array,
            default: () => [],
        },
    },
    setup(props) {
        const hasTransferMoves = computed(function() {
            // The Pokémon has transfer moves if there are multiple generations
            // among the version groups.
            const generationIds = props.versionGroups.map(vg => vg.generationId);
            return new Set(generationIds).size > 1;
        });

        const showTransferMovesJson = window.localStorage.getItem('dexPokemonShowTransferMoves') ?? 'false';
        const showTransferMovesParsed = JSON.parse(showTransferMovesJson);
        const showTransferMoves = ref(showTransferMovesParsed);

        const toggleTransferMoves = function() {
            showTransferMoves.value = !showTransferMoves.value;
            window.localStorage.setItem('dexPokemonShowTransferMoves', showTransferMoves.value);
        };

        const showTypeFilters = ref(false);
        const toggleTypeFilters = function() {
            showTypeFilters.value = !showTypeFilters.value;
        };

        const filterTypes = ref([]);
        watch(
            () => props.types,
            () => filterTypes.value = props.types.map(t => t.identifier),
            { immediate: true },
        );

        const selectAllTypes = function() {
            filterTypes.value = props.types.map(t => t.identifier);
        };
        const unselectAllTypes = function() {
            filterTypes.value = [];
        };

        const showCategoryFilters = ref(false);
        const toggleCategoryFilters = function() {
            showCategoryFilters.value = !showCategoryFilters.value;
        };

        const filterCategories = ref([]);
        watch(
            () => props.categories,
            () => filterCategories.value = props.categories.map(c => c.identifier),
            { immediate: true },
        );

        const selectAllCategories = function() {
            filterCategories.value = props.categories.map(c => c.identifier);
        };
        const unselectAllCategories = function() {
            filterCategories.value = [];
        };

        const visibleVersionGroups = computed(function() {
            if (showTransferMoves.value) {
                return props.versionGroups;
            }

            return props.versionGroups.filter(vg => vg.generationId === props.versionGroup.generationId);
        });
        const visibleTypes = computed(function() {
            if (!showTypeFilters.value || filterTypes.value.length === 0) {
                return props.types.map(t => t.identifier);
            }

            return filterTypes.value;
        });
        const visibleCategories = computed(function() {
            if (!showCategoryFilters.value || filterCategories.value.length === 0) {
                return props.categories.map(c => c.identifier);
            }

            return filterCategories.value;
        });
        const visibleMethods = computed(function() {
            if (showTransferMoves.value && !showTypeFilters.value && !showCategoryFilters.value) {
                return props.methods;
            }

            return props.methods.filter(me => {
                return me.moves.some(mo => {
                    return visibleVersionGroups.value.some(vg => vg.identifier in mo.vgData)
                        && visibleTypes.value.includes(mo.type.identifier)
                        && visibleCategories.value.includes(mo.category.identifier)
                    ;
                });
            });
        });

        const showMoveDescriptionsJson = window.localStorage.getItem('dexPokemonShowMoveDescriptions') ?? 'true';
        const showMoveDescriptionsParsed = JSON.parse(showMoveDescriptionsJson);
        const showMoveDescriptions = ref(showMoveDescriptionsParsed);

        const toggleMoveDescriptions = function() {
            showMoveDescriptions.value = !showMoveDescriptions.value;
            window.localStorage.setItem('dexPokemonShowMoveDescriptions', showMoveDescriptions.value);
        };

        return {
            hasTransferMoves,
            showTransferMoves,
            toggleTransferMoves,
            showTypeFilters,
            toggleTypeFilters,
            filterTypes,
            selectAllTypes,
            unselectAllTypes,
            showCategoryFilters,
            toggleCategoryFilters,
            filterCategories,
            selectAllCategories,
            unselectAllCategories,
            visibleVersionGroups,
            visibleTypes,
            visibleCategories,
            visibleMethods,
            showMoveDescriptions,
            toggleMoveDescriptions,
        };
    },
    template: `
        <div>
            <h2 class="dex-section__title">Moves</h2>

            <div v-if="hasTransferMoves">
                <label>
                    <input type="checkbox" v-model="showTransferMoves" @click="toggleTransferMoves" />
                    <template v-if="versionGroup.generationId > 1">Show transfer moves</template>
                    <template v-else>Show tradeback moves</template>
                </label>
            </div>

            <div>
                <span @click="toggleTypeFilters">
                    <template v-if="!showTypeFilters">&#9654;</template>
                    <template v-if="showTypeFilters">&#9660;</template>
                    Filter by type
                </span>
            </div>
            <div v-if="showTypeFilters">
                <div class="dex-pokemon-moves__filter-types">
                    <label v-for="t in types" class="dex-pokemon-moves__filter-type">
                        <img class="dex-type-icon" :src="'/images/types/' + t.icon" :alt="t.name" v-tooltip="t.name"
                            :class="{
                                'dex-pokemon-moves__filter-type--inactive': !filterTypes.includes(t.identifier),
                            }"
                        />
                        <input type="checkbox" class="dex-pokemon-moves__filter-type-input"
                            v-model="filterTypes" :value="t.identifier"
                        />
                    </label>
                </div>
                <div class="dex-pokemon-moves__filter-buttons">
                    <button type="button" @click="selectAllTypes">Select All</button>
                    <button type="button" @click="unselectAllTypes">Unselect All</button>
                </div>
            </div>

            <div>
                <span @click="toggleCategoryFilters">
                    <template v-if="!showCategoryFilters">&#9654;</template>
                    <template v-if="showCategoryFilters">&#9660;</template>
                    Filter by category
                </span>
            </div>
            <div v-if="showCategoryFilters">
                <div class="dex-pokemon-moves__filter-categories">
                    <label v-for="c in categories" class="dex-pokemon-moves__filter-category">
                        <img :src="'/images/categories/' + c.icon" :alt="c.name" v-tooltip="c.name"
                            :class="{
                                'dex-pokemon-moves__filter-category--inactive': !filterCategories.includes(c.identifier),
                            }"
                        />
                        <input type="checkbox" class="dex-pokemon-moves__filter-category-input"
                            v-model="filterCategories" :value="c.identifier"
                        />
                    </label>
                </div>
                <div class="dex-pokemon-moves__filter-buttons">
                    <button type="button" @click="selectAllCategories">Select All</button>
                    <button type="button" @click="unselectAllCategories">Unselect All</button>
                </div>
            </div>

            <nav class="dex-move__methods-nav">
                <div>{{ pokemon.name }} can learn moves in the following ways:</div>
                <ul class="dex-move__method-links">
                    <li v-for="method in visibleMethods" :key="method.identifier">
                        <a :href="'#' + method.identifier + '-moves'" class="dex-link">{{ method.name }}</a>
                    </li>
                </ul>
            </nav>

            <div v-if="versionGroup.hasMoveDescriptions" class="dex-pokemon-moves__show-descriptions">
                <label>
                    <input type="checkbox" v-model="showMoveDescriptions" @click="toggleMoveDescriptions" />
                    Show move descriptions
                </label>
            </div>

            <table class="dex-table dex-table--full-width">
                <tbody is="vue:dex-pokemon-method-moves"
                    v-for="method in visibleMethods" :key="method.identifier"
                    :method="method"
                    :version-group="versionGroup"
                    :pokemon="pokemon"
                    :version-groups="visibleVersionGroups"
                    :types="visibleTypes"
                    :categories="visibleCategories"
                    :show-move-descriptions="showMoveDescriptions"
                ></tbody>
            </table>
        </div>
    `,
};
