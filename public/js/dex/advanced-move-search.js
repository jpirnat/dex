const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexMovesTable from '../components/dex-moves-table.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexMovesTable,
    },
    directives: {
        tooltip: vTooltip,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);
        const versionGroup = ref({});
        const types = ref([]);
        const categories = ref([]);
        const flags = ref([]);
        const pokemons = ref([]);

        // Types - data.
        const showTypeFiltersJson = window.localStorage.getItem('moveSearchShowTypeFilters') ?? 'true';
        const showTypeFiltersParsed = JSON.parse(showTypeFiltersJson);
        const showTypeFilters = ref(showTypeFiltersParsed);
        const filterTypes = ref([]);

        // Types - methods.
        const toggleTypeFilters = function() {
            showTypeFilters.value = !showTypeFilters.value;
            window.localStorage.setItem('moveSearchShowTypeFilters', showTypeFilters.value);
        };
        const selectAllTypes = function() {
            filterTypes.value = types.value.map(t => t.identifier);
        };
        const unselectAllTypes = function() {
            filterTypes.value = [];
        };

        // Categories - data.
        const showCategoryFiltersJson = window.localStorage.getItem('moveSearchShowCategoryFilters') ?? 'true';
        const showCategoryFiltersParsed = JSON.parse(showCategoryFiltersJson);
        const showCategoryFilters = ref(showCategoryFiltersParsed);
        const filterCategories = ref([]);

        // Categories - methods.
        const toggleCategoryFilters = function() {
            showCategoryFilters.value = !showCategoryFilters.value;
            window.localStorage.setItem('moveSearchShowCategoryFilters', showCategoryFilters.value);
        };
        const selectAllCategories = function() {
            filterCategories.value = categories.value.map(c => c.identifier);
        };
        const unselectAllCategories = function() {
            filterCategories.value = [];
        };

        // Flags - data.
        const showFlagFiltersJson = window.localStorage.getItem('moveSearchShowFlagFilters') ?? 'true';
        const showFlagFiltersParsed = JSON.parse(showFlagFiltersJson);
        const showFlagFilters = ref(showFlagFiltersParsed);
        const filterFlags = ref({});

        // Flags - methods.
        const toggleFlagFilters = function() {
            showFlagFilters.value = !showFlagFilters.value;
            window.localStorage.setItem('moveSearchShowFlagFilters', showFlagFilters.value);
        };
        const resetAllFlags = function() {
            flags.value.forEach(f => filterFlags.value[f.identifier] = null);
        };

        // Pokémon - data.
        const pokemonName = ref('');
        const selectedPokemon = ref(null);
        const includeTransferMovesJson = window.localStorage.getItem('moveSearchIncludeTransferMoves') ?? 'false';
        const includeTransferMovesParsed = JSON.parse(includeTransferMovesJson);
        const includeTransferMoves = ref(includeTransferMovesParsed);

        // Pokémon - computed.
        const filteredPokemons = computed(function() {
            if (!pokemonName.value) {
                return pokemons.value;
            }

            return pokemons.value.filter(p => p.name.toLowerCase().includes(pokemonName.value.toLowerCase()));
        });

        // Pokémon - methods.
        const onChangePokemonName = function() {
            if (pokemonName.value === '') {
                selectedPokemon.value = null;
                return;
            }

            const exactPokemon = filteredPokemons.value.find(p => p.name.toLowerCase() === pokemonName.value.toLowerCase());
            if (exactPokemon) {
                selectedPokemon.value = exactPokemon;
                return;
            }

            if (filteredPokemons.value.length === 1) {
                selectedPokemon.value = filteredPokemons.value[0];
            }
        };
        const clearPokemonName = function() {
            pokemonName.value = '';
            onChangePokemonName();
        };
        const onChangeIncludeTransferMoves = function() {
            window.localStorage.setItem('moveSearchIncludeTransferMoves', includeTransferMoves.value);
        };

        // Searching - data.
        const isLoading = ref(false);
        const searchHasBeenDone = ref(false);
        const joinCharacter = '.';
        const moves = ref([]);
        const filterName = ref('');
        const filterDescription = ref('');

        // Searching - computed.
        const yesFlagIdentifiers = computed(function() {
            return flags.value.filter(f => filterFlags.value[f.identifier] === 'yes').map(f => f.identifier);
        });
        const noFlagIdentifiers = computed(function() {
            return flags.value.filter(f => filterFlags.value[f.identifier] === 'no').map(f => f.identifier);
        });
        const queryParams = computed(function() {
            const queryParams = [];

            if (filterTypes.value.length > 0 && filterTypes.value.length < types.value.length) {
                const typesJoined = filterTypes.value.join(joinCharacter);
                queryParams.push(`types=${encodeURIComponent(typesJoined)}`);
            }
            if (filterCategories.value.length > 0 && filterCategories.value.length < categories.value.length) {
                const categoriesJoined = filterCategories.value.join(joinCharacter);
                queryParams.push(`categories=${encodeURIComponent(categoriesJoined)}`);
            }
            if (yesFlagIdentifiers.value.length > 0) {
                const yesFlagsJoined = yesFlagIdentifiers.value.join(joinCharacter);
                queryParams.push(`yesFlags=${encodeURIComponent(yesFlagsJoined)}`);
            }
            if (noFlagIdentifiers.value.length > 0) {
                const noFlagsJoined = noFlagIdentifiers.value.join(joinCharacter);
                queryParams.push(`noFlags=${encodeURIComponent(noFlagsJoined)}`);
            }
            if (selectedPokemon.value !== null) {
                const pokemon = selectedPokemon.value.identifier;
                queryParams.push(`pokemon=${encodeURIComponent(pokemon)}`);

                if (versionGroup.value.hasTransferMoves && includeTransferMoves.value) {
                    queryParams.push(`includeTransferMoves=true`);
                }
            }

            return queryParams.length > 0
                ? '?' + queryParams.join('&')
                : '';
        });

        // Searching - methods.
        const updateUrl = function() {
            const url = new URL(window.location);
            history.replaceState({}, document.title, url.pathname + queryParams.value);
        };
        const search = async function() {
            const url = new URL(window.location);

            isLoading.value = true;
            const response = await fetch(url.pathname, {
                method: 'POST',
                credentials: 'same-origin',
                headers: new Headers({
                    'Content-Type': 'application/json',
                }),
                body: JSON.stringify({
                    typeIdentifiers: filterTypes.value,
                    categoryIdentifiers: filterCategories.value,
                    yesFlagIdentifiers: yesFlagIdentifiers.value,
                    noFlagIdentifiers: noFlagIdentifiers.value,
                    pokemonIdentifier: selectedPokemon.value !== null
                        ? selectedPokemon.value.identifier
                        : '',
                    includeTransferMoves: versionGroup.value.hasTransferMoves && includeTransferMoves.value,
                }),
            });
            const json = await response.json();

            isLoading.value = false;
            searchHasBeenDone.value = true;
            filterName.value = '';
            filterDescription.value = '';

            if (!json.data) {
                return;
            }

            const data = json.data;

            moves.value = data.moves;
        };
        const updateUrlAndSearch = function() {
            updateUrl();
            search();
        };
        const readUrlAndSearch = function() {
            const url = new URL(window.location);
            const searchParams = url.searchParams;

            const types = searchParams.get('types');
            if (types) {
                types.split(joinCharacter).forEach(t => {
                    filterTypes.value.push(t);
                });
            }

            const categories = searchParams.get('categories');
            if (categories) {
                categories.split(joinCharacter).forEach(c => {
                    filterCategories.value.push(c);
                });
            }

            const yesFlags = searchParams.get('yesFlags');
            if (yesFlags) {
                yesFlags.split(joinCharacter).forEach(f => {
                    filterFlags.value[f] = 'yes';
                });
            }

            const noFlags = searchParams.get('noFlags');
            if (noFlags) {
                noFlags.split(joinCharacter).forEach(f => {
                    filterFlags.value[f] = 'no';
                });
            }

            const pokemon = searchParams.get('pokemon');
            if (pokemon) {
                const exactPokemon = pokemons.value.find(p => p.identifier === pokemon);
                if (exactPokemon) {
                    selectedPokemon.value = exactPokemon;
                    pokemonName.value = exactPokemon.name;
                }
            }

            const includeTransferMovesParam = searchParams.get('includeTransferMoves');
            if (includeTransferMovesParam) {
                includeTransferMoves.value = true;
            }

            search();
        };


        const loadData = async function() {
            const url = new URL(window.location);
            const response = await fetch('/data' + url.pathname, {
                credentials: 'same-origin',
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            if (data.redirect) {
                window.location.assign(data.redirect);
                return;
            }

            isFirstLoadComplete.value = true;

            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;
            versionGroup.value = data.versionGroup;
            types.value = data.types;
            categories.value = data.categories;
            flags.value = data.flags;
            pokemons.value = data.pokemons;

            flags.value.forEach(f => filterFlags.value[f.identifier] = null);

            if (url.searchParams.size) {
                readUrlAndSearch();
            }
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            types,
            categories,
            flags,
            pokemons,
            showTypeFilters,
            filterTypes,
            toggleTypeFilters,
            selectAllTypes,
            unselectAllTypes,
            showCategoryFilters,
            filterCategories,
            toggleCategoryFilters,
            selectAllCategories,
            unselectAllCategories,
            showFlagFilters,
            filterFlags,
            toggleFlagFilters,
            resetAllFlags,
            pokemonName,
            selectedPokemon,
            includeTransferMoves,
            filteredPokemons,
            onChangePokemonName,
            clearPokemonName,
            onChangeIncludeTransferMoves,
            isLoading,
            searchHasBeenDone,
            moves,
            filterName,
            filterDescription,
            updateUrlAndSearch,
        };
    },
});

app.mount('#app');
