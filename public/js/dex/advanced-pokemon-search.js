const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPokemonsTable from '../components/dex-pokemons-table.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPokemonsTable,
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
        const abilities = ref([]);
        const eggGroups = ref([]);
        const genderRatios = ref([]);
        const moves = ref([]);
        const stats = ref([]);

        // Types - data.
        const showTypeFiltersJson = window.localStorage.getItem('pokemonSearchShowTypeFilters') ?? 'true';
        const showTypeFiltersParsed = JSON.parse(showTypeFiltersJson);
        const showTypeFilters = ref(showTypeFiltersParsed);
        const selectedTypes = ref([]);
        const typesOperator = ref('both');
        const selectedResistances = ref([]);
        const includeAbilityMatchups = ref(false);

        // Types - methods.
        const toggleTypeFilters = function() {
            showTypeFilters.value = !showTypeFilters.value;
            window.localStorage.setItem('pokemonSearchShowTypeFilters', showTypeFilters.value);
        };
        const onChangeSelectedTypes = function() {
            if (selectedTypes.value.length > 2 && typesOperator.value === 'both') {
                typesOperator.value = 'any';
            }
        };

        // Abilities - data.
        const showAbilityFiltersJson = window.localStorage.getItem('pokemonSearchShowAbilityFilters') ?? 'true';
        const showAbilityFiltersParsed = JSON.parse(showAbilityFiltersJson);
        const showAbilityFilters = ref(showAbilityFiltersParsed);
        const abilityName = ref('');
        const selectedAbility = ref(null);

        // Abilities - computed.
        const filteredAbilities = computed(function() {
            if (!abilityName.value) {
                return abilities.value;
            }

            return abilities.value.filter(a => {
                const name = a.name.toLowerCase();
                return name.includes(abilityName.value.toLowerCase());
            });
        });

        // Abilities - methods.
        const toggleAbilityFilters = function() {
            showAbilityFilters.value = !showAbilityFilters.value;
            window.localStorage.setItem('pokemonSearchShowAbilityFilters', showAbilityFilters.value);
        };
        const onChangeAbilityName = function() {
            if (abilityName.value === '') {
                selectedAbility.value = null;
                return;
            }

            const exactAbility = filteredAbilities.value.find(a => a.name.toLowerCase() === abilityName.value.toLowerCase());
            if (exactAbility) {
                selectedAbility.value = exactAbility;
                return;
            }

            if (filteredAbilities.value.length === 1) {
                selectedAbility.value = filteredAbilities.value[0];
            }
        };
        const clearAbilityName = function() {
            abilityName.value = '';
            onChangeAbilityName();
        };

        // Breeding - data.
        const showBreedingFiltersJson = window.localStorage.getItem('pokemonSearchShowBreedingFilters') ?? 'true';
        const showBreedingFiltersParsed = JSON.parse(showBreedingFiltersJson);
        const showBreedingFilters = ref(showBreedingFiltersParsed);
        const selectedEggGroups = ref([]);
        const eggGroupsOperator = ref('any');
        const selectedGenderRatios = ref([]);
        const genderRatiosOperator = ref('any');

        // Breeding - methods.
        const toggleBreedingFilters = function() {
            showBreedingFilters.value = !showBreedingFilters.value;
            window.localStorage.setItem('pokemonSearchShowBreedingFilters', showBreedingFilters.value);
        };
        const onChangeSelectedEggGroups = function() {
            if (selectedEggGroups.value.length > 2 && eggGroupsOperator.value === 'both') {
                eggGroupsOperator.value = 'any';
            }
        };

        // Moves - data.
        const showMoveFiltersJson = window.localStorage.getItem('pokemonSearchShowMoveFilters') ?? 'true';
        const showMoveFiltersParsed = JSON.parse(showMoveFiltersJson);
        const showMoveFilters = ref(showMoveFiltersParsed);
        const maxMovesetLength = 4;
        const moveNames = ref([]);
        const selectedMoves = ref([]);
        for (let i = 0; i < maxMovesetLength; i++) {
            moveNames.value[i] = '';
            selectedMoves.value[i] = null;
        }
        const includeTransferMovesJson = window.localStorage.getItem('pokemonSearchIncludeTransferMoves') ?? 'true';
        const includeTransferMovesParsed = JSON.parse(includeTransferMovesJson);
        const includeTransferMoves = ref(includeTransferMovesParsed);

        // Moves - computed.
        const filteredMoves = computed(function() {
            const filteredMoves = [];

            for (let i = 0; i < maxMovesetLength; i++) {
                if (moveNames.value[i]) {
                    filteredMoves[i] = moves.value.filter(m => m.name.toLowerCase().includes(moveNames.value[i].toLowerCase()));
                } else {
                    filteredMoves[i] = moves.value;
                }
            }

            return filteredMoves;
        });
        const selectedMoveIdentifiers = computed(function() {
            const moveIdentifiers = [];

            for (let i = 0; i < maxMovesetLength; i++) {
                if (selectedMoves.value[i] !== null) {
                    moveIdentifiers.push(selectedMoves.value[i].identifier);
                }
            }

            return moveIdentifiers;
        });

        // Moves - methods.
        const toggleMoveFilters = function() {
            showMoveFilters.value = !showMoveFilters.value;
            window.localStorage.setItem('pokemonSearchShowMoveFilters', showMoveFilters.value);
        };
        const onChangeMoveName = function(i) {
            if (moveNames.value[i] === '') {
                selectedMoves.value[i] = null;
                return;
            }

            const exactMove = filteredMoves.value[i].find(m => m.name.toLowerCase() === moveNames.value[i].toLowerCase());
            if (exactMove) {
                selectedMoves.value[i] = exactMove;
                return;
            }

            if (filteredMoves.value[i].length === 1) {
                selectedMoves.value[i] = filteredMoves.value[i][0];
            }
        };
        const clearMoveName = function(i) {
            moveNames.value[i] = '';
            onChangeMoveName(i);
        };
        const onChangeIncludeTransferMoves = function() {
            window.localStorage.setItem('pokemonSearchIncludeTransferMoves', includeTransferMoves.value);
        };

        // Searching - data.
        const isLoading = ref(false);
        const searchHasBeenDone = ref(false);
        const joinCharacter = '.';
        const pokemons = ref([]);
        const filterName = ref('');

        // Searching - computed.
        const queryParams = computed(function() {
            const queryParams = [];

            if (selectedTypes.value.length > 0) {
                const typesJoined = selectedTypes.value.join(joinCharacter);
                queryParams.push(`types=${encodeURIComponent(typesJoined)}`);
                if (selectedTypes.value.length > 1) {
                    queryParams.push(`typesOperator=${encodeURIComponent(typesOperator.value)}`);
                }
            }

            if (selectedResistances.value.length > 0) {
                const resistancesJoined = selectedResistances.value.join(joinCharacter);
                queryParams.push(`resistances=${encodeURIComponent(resistancesJoined)}`);

                if (versionGroup.value.hasAbilities && includeAbilityMatchups.value) {
                    queryParams.push(`includeAbilityMatchups=true`);
                }
            }

            if (selectedAbility.value !== null) {
                const ability = selectedAbility.value.identifier;
                queryParams.push(`ability=${encodeURIComponent(ability)}`);
            }

            if (selectedEggGroups.value.length > 0) {
                const eggGroupsJoined = selectedEggGroups.value.join(joinCharacter);
                queryParams.push(`eggGroups=${encodeURIComponent(eggGroupsJoined)}`);
                if (selectedEggGroups.value.length > 1) {
                    queryParams.push(`eggGroupsOperator=${encodeURIComponent(eggGroupsOperator.value)}`);
                }
            }

            if (selectedGenderRatios.value.length > 0) {
                const genderRatiosJoined = selectedGenderRatios.value.join(joinCharacter);
                queryParams.push(`genderRatios=${encodeURIComponent(genderRatiosJoined)}`);
                queryParams.push(`genderRatiosOperator=${encodeURIComponent(genderRatiosOperator.value)}`);
            }

            const theSelectedMoves = selectedMoves.value.filter(m => m !== null);
            if (theSelectedMoves.length > 0) {
                const movesJoined = theSelectedMoves.map(m => m.identifier).join(joinCharacter);
                queryParams.push(`moves=${encodeURIComponent(movesJoined)}`);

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

            const matchups = {};
            selectedResistances.value.forEach(t => {
                matchups[t] = ['lt1'];
            });

            isLoading.value = true;
            const response = await fetch(url.pathname, {
                method: 'POST',
                credentials: 'same-origin',
                headers: new Headers({
                    'Content-Type': 'application/json',
                }),
                body: JSON.stringify({
                    typeIdentifiers: selectedTypes.value,
                    typesOperator: typesOperator.value,
                    matchups: matchups,
                    includeAbilityMatchups: versionGroup.value.hasAbilities && includeAbilityMatchups.value,
                    abilityIdentifier: selectedAbility.value !== null
                        ? selectedAbility.value.identifier
                        : '',
                    eggGroupIdentifiers: selectedEggGroups.value,
                    eggGroupsOperator: eggGroupsOperator.value,
                    genderRatios: selectedGenderRatios.value,
                    genderRatiosOperator: genderRatiosOperator.value,
                    moveIdentifiers: selectedMoveIdentifiers.value,
                    includeTransferMoves: versionGroup.value.hasTransferMoves && includeTransferMoves.value,
                }),
            });
            const json = await response.json();

            isLoading.value = false;
            searchHasBeenDone.value = true;
            filterName.value = '';

            if (!json.data) {
                return;
            }

            const data = json.data;

            pokemons.value = data.pokemons;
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
                    selectedTypes.value.push(t);
                });
                const typesOperatorValue = searchParams.get('typesOperator');
                typesOperator.value = typesOperatorValue ? typesOperatorValue : 'any';
            }

            const resistances = searchParams.get('resistances');
            if (resistances) {
                resistances.split(joinCharacter).forEach(t => {
                    selectedResistances.value.push(t);
                });
            }

            const includeAbilityMatchupsParam = searchParams.get('includeAbilityMatchups');
            if (includeAbilityMatchupsParam) {
                includeAbilityMatchups.value = true;
            }

            const ability = searchParams.get('ability');
            if (ability) {
                const exactAbility = abilities.value.find(a => a.identifier === ability);
                if (exactAbility) {
                    selectedAbility.value = exactAbility;
                    abilityName.value = exactAbility.name;
                }
            }

            const eggGroups = searchParams.get('eggGroups');
            if (eggGroups) {
                eggGroups.split(joinCharacter).forEach(e => {
                    selectedEggGroups.value.push(e);
                });
                const eggGroupsOperatorValue = searchParams.get('eggGroupsOperator');
                eggGroupsOperator.value = eggGroupsOperatorValue ? eggGroupsOperatorValue : 'any';
            }

            const genderRatios = searchParams.get('genderRatios');
            if (genderRatios) {
                genderRatios.split(joinCharacter).forEach(g => {
                    selectedGenderRatios.value.push(g);
                });
                const genderRatiosOperatorValue = searchParams.get('genderRatiosOperator');
                genderRatiosOperator.value = genderRatiosOperatorValue ? genderRatiosOperatorValue : 'any';
            }

            const movesParam = searchParams.get('moves');
            if (movesParam) {
                let i = 0;
                movesParam.split(joinCharacter).forEach(mIdentifier => {
                    if (i >= maxMovesetLength) {
                        return;
                    }

                    const exactMove = moves.value.find(m => m.identifier === mIdentifier);
                    if (exactMove) {
                        selectedMoves.value[i] = exactMove;
                        moveNames.value[i] = exactMove.name;
                        i++;
                    }
                });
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
            abilities.value = data.abilities;
            eggGroups.value = data.eggGroups;
            genderRatios.value = data.genderRatios;
            moves.value = data.moves;
            stats.value = data.stats;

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
            abilities,
            eggGroups,
            genderRatios,
            moves,
            stats,
            showTypeFilters,
            selectedTypes,
            typesOperator,
            selectedResistances,
            includeAbilityMatchups,
            toggleTypeFilters,
            onChangeSelectedTypes,
            showAbilityFilters,
            abilityName,
            selectedAbility,
            filteredAbilities,
            toggleAbilityFilters,
            onChangeAbilityName,
            clearAbilityName,
            showBreedingFilters,
            selectedEggGroups,
            eggGroupsOperator,
            selectedGenderRatios,
            genderRatiosOperator,
            toggleBreedingFilters,
            onChangeSelectedEggGroups,
            showMoveFilters,
            maxMovesetLength,
            moveNames,
            selectedMoves,
            includeTransferMoves,
            filteredMoves,
            toggleMoveFilters,
            onChangeMoveName,
            clearMoveName,
            onChangeIncludeTransferMoves,
            isLoading,
            searchHasBeenDone,
            pokemons,
            filterName,
            updateUrlAndSearch,
        };
    },
});

app.mount('#app');
