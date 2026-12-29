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
        const characteristics = ref([]);
        const types = ref([]);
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

        const characteristicName = ref('');
        const filteredCharacteristics = computed(function() {
            if (!characteristicName.value) {
                return characteristics.value;
            }

            return characteristics.value.filter(c => c.name.toLowerCase().includes(characteristicName.value.toLowerCase()));
        });

        const selectedCharacteristic = ref(null);
        const onChangeCharacteristicName = function() {
            if (characteristicName.value === '') {
                selectedCharacteristic.value = null;
                return;
            }

            if (filteredCharacteristics.value.length === 1) {
                selectedCharacteristic.value = filteredCharacteristics.value[0];
                return;
            }
        };
        const clearCharacteristicName = function() {
            characteristicName.value = '';
            onChangeCharacteristicName();
        };

        const hpTypeName = ref('');
        const filteredHpTypes = computed(function() {
            if (!hpTypeName.value) {
                return types.value;
            }

            return types.value.filter(t => t.name.toLowerCase().includes(hpTypeName.value.toLowerCase()));
        });

        const selectedHpType = ref(null);
        const onChangeHpTypeName = function() {
            if (hpTypeName.value === '') {
                selectedHpType.value = null;
                return;
            }

            if (filteredHpTypes.value.length === 1) {
                selectedHpType.value = filteredHpTypes.value[0];
                return;
            }
        };
        const clearHpTypeName = function() {
            hpTypeName.value = '';
            onChangeHpTypeName();
        };

        const atLevel = ref([]);
        const addLevel = function() {
            let previousLevel = 0;
            let previousFinal = {};
            let previousEvs = {};
            stats.value.forEach(s => {
                previousEvs[s.identifier] = 0;
            });

            if (atLevel.value.length > 0) {
                previousLevel = atLevel.value[atLevel.value.length - 1].level;
                previousFinal = atLevel.value[atLevel.value.length - 1].finalStats;
                previousEvs = atLevel.value[atLevel.value.length - 1].evs;
            }

            const finalStats = {};
            const evs = {};
            stats.value.forEach(s => {
                finalStats[s.identifier] = previousFinal[s.identifier];
            });
            stats.value.forEach(s => {
                evs[s.identifier] = previousEvs[s.identifier];
            });

            atLevel.value.push({
                level: Math.min(previousLevel + 1, 100),
                finalStats: finalStats,
                evs: evs,
            });
        };
        const removeLevel = function(atLevelIndex) {
            atLevel.value.splice(atLevelIndex, 1);
        };

        const ivs = ref({});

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
            characteristics.value = data.characteristics;
            types.value = data.types;
            stats.value = data.stats;

            addLevel();

            stats.value.forEach(s => {
                ivs.value[s.identifier] = '???';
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
                    characteristicIdentifier: selectedCharacteristic.value !== null
                        ? selectedCharacteristic.value.identifier
                        : '',
                    hpTypeIdentifier: selectedHpType.value !== null
                        ? selectedHpType.value.identifier
                        : '',
                    atLevel: atLevel.value,
                }),
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            ivs.value = data.ivs;
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            pokemons,
            natures,
            characteristics,
            types,
            stats,
            pokemonName,
            selectedPokemon,
            onChangePokemonName,
            clearPokemonName,
            natureName,
            selectedNature,
            onChangeNatureName,
            clearNatureName,
            characteristicName,
            selectedCharacteristic,
            onChangeCharacteristicName,
            clearCharacteristicName,
            hpTypeName,
            selectedHpType,
            onChangeHpTypeName,
            clearHpTypeName,
            atLevel,
            addLevel,
            removeLevel,
            ivs,
            queryParams,
            isCalculateDisabled,
            calculate,
        };
    },
});

app.mount('#app');
