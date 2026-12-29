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

        const level = ref(100);
        const friendship = ref(255);
        const ivs = ref({});
        const evs = ref({});
        const avs = ref({});
        const effortLevels = ref({});
        const statPoints = ref({});
        const finalStats = ref({});
        const cp = ref(0);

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

            stats.forEach(s => {
                ivs.value[s.identifier] = versionGroup.value.maxIv;
                evs.value[s.identifier] = 0;
                avs.value[s.identifier] = 0;
                effortLevels.value[s.identifier] = 0;
                statPoints.value[s.identifier] = 0;
                finalStats.value[s.identifier] = '???';
            });

            const queryPokemonIdentifier = url.searchParams.get('pokemon');
            if (queryPokemonIdentifier) {
                const exactPokemon = pokemons.value.find(p => p.identifier === queryPokemonIdentifier);
                if (exactPokemon) {
                    selectedPokemon.value = exactPokemon;
                    pokemonName.value = exactPokemon.name;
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
                    level: level.value,
                    friendship: friendship.value,
                    ivs: ivs.value,
                    evs: evs.value,
                    avs: avs.value,
                    effortLevels: effortLevels.value,
                    statPoints: statPoints.value,
                }),
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            finalStats.value = data.finalStats;
            cp.value = data.cp;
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
            level,
            friendship,
            ivs,
            evs,
            avs,
            effortLevels,
            statPoints,
            finalStats,
            cp,
            queryParams,
            isCalculateDisabled,
            calculate,
        };
    },
});

app.mount('#app');
