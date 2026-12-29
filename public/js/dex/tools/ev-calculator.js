const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../../components/dex-breadcrumbs.js';
import DexTypeLink from '../../components/dex-type-link.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const pokemons = ref([]);
        const natures = ref([]);
        const stats = ref([]);

        const pokemonName = ref('');
        const filteredPokemons = computed(function() {
            if (!pokemonName.value) {
                return pokemons.value;
            }

            return pokemons.value.filter(p => p.name.toLowerCase().includes(pokemonName.value.toLowerCase()));
        });

        const selectedPokemon = ref(null);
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
                return;
            }
        };
        const clearPokemonName = function() {
            pokemonName.value = '';
            onChangePokemonName();
        };

        const natureName = ref('');
        const filteredNatures = computed(function() {
            if (!natureName.value) {
                return natures.value;
            }

            return natures.value.filter(n => n.expandedName.toLowerCase().includes(natureName.value.toLowerCase()));
        });

        const selectedNature = ref(null);
        const onChangeNatureName = function() {
            if (natureName.value === '') {
                selectedNature.value = null;
                return;
            }

            if (filteredNatures.value.length === 1) {
                selectedNature.value = filteredNatures.value[0];
                return;
            }
        };
        const clearNatureName = function() {
            natureName.value = '';
            onChangeNatureName();
        };

        const atLevel = ref([]);
        const addLevel = function() {
            let previousLevel = 0;
            let previousFinal = {};

            if (atLevel.value.length > 0) {
                previousLevel = atLevel.value[atLevel.value.length - 1].level;
                previousFinal = atLevel.value[atLevel.value.length - 1].finalStats;
            }

            const finalStats = {};
            stats.value.forEach(s => {
                finalStats[s.identifier] = previousFinal[s.identifier];
            });

            atLevel.value.push({
                level: Math.min(previousLevel + 1, 100),
                finalStats: finalStats,
            });
        };
        const removeLevel = function(atLevelIndex) {
            atLevel.value.splice(atLevelIndex, 1);
        };

        const ivs = ref({});
        const evs = ref({});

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
            pokemons.value = data.pokemons;
            natures.value = data.natures;
            stats.value = data.stats;

            addLevel();

            stats.forEach(s => {
                ivs.value[s.identifier] = 31;
                evs.value[s.identifier] = '???';
            });

            const queryPokemonIdentifier = url.searchParams.get('pokemon');
            if (queryPokemonIdentifier) {
                const exactPokemon = pokemons.value.find(p => p.identifier === queryPokemonIdentifier);
                if (exactPokemon) {
                    selectedPokemon.value = exactPokemon;
                    pokemonName = exactPokemon.name;
                }
            }
        };
        loadData();

        const queryParams = computed(function() {
            const queryParams = [];

            if (selectedPokemon.value !== null) {
                queryParams.push(`pokemon=${selectedPokemon.value.identifier}`);
            }

            return queryParams.length > 0
                ? '?' + queryParams.join('&')
                : '';
        });

        const isCalculateDisabled = computed(function() {
            return selectedPokemon.value === null;
        });
        const calculate = async function() {
            if (isCalculateDisabled.value) {
                return;
            }

            const url = new URL(window.location);

            const response = await fetch(url.pathname, {
                method: 'POST',
                credentials: 'same-origin',
                headers: new Headers({
                    'Content-Type': 'application/json',
                }),
                body: JSON.stringify({
                    pokemonIdentifier: selectedPokemon.value !== null
                        ? selectedPokemon.value.identifier
                        : '',
                    natureIdentifier: selectedNature.value !== null
                        ? selectedNature.value.identifier
                        : '',
                    ivs: ivs.value,
                    atLevel: atLevel.value,
                }),
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            evs.value = data.evs;
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            pokemons,
            natures,
            stats,
            pokemonName,
            selectedPokemon,
            onChangePokemonName,
            clearPokemonName,
            natureName,
            selectedNature,
            onChangeNatureName,
            clearNatureName,
            atLevel,
            addLevel,
            removeLevel,
            ivs,
            evs,
            queryParams,
            isCalculateDisabled,
            calculate,
        };
    },
});

app.mount('#app');
