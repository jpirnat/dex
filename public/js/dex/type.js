const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import DexPokemonsTable from '../components/dex-pokemons-table.js';
import DexMovesTable from '../components/dex-moves-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        DexPokemonsTable,
        DexMovesTable,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const type = ref({});
        const types = ref([]);
        const damageDealt = ref({});
        const damageTaken = ref({});
        const pokemons = ref([]);
        const stats = ref([]);
        const moves = ref([]);

        const filterPokemonName = ref('');
        const filterMoveName = ref('');
        const filterMoveDescription = ref('');

        const queryParams = computed(function() {
            const queryParams = [];

            if (filterPokemonName.value) {
                queryParams.push(`pokemonName=${encodeURIComponent(filterPokemonName.value)}`);
            }
            if (filterMoveName.value) {
                queryParams.push(`moveName=${encodeURIComponent(filterMoveName.value)}`);
            }
            if (filterMoveDescription.value) {
                queryParams.push(`moveDescription=${encodeURIComponent(filterMoveDescription.value)}`);
            }

            return queryParams.length > 0
                ? '?' + queryParams.join('&')
                : '';
        });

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

            document.title = data.title;
            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            type.value = data.type;
            types.value = data.types;
            damageDealt.value = data.damageDealt;
            damageTaken.value = data.damageTaken;
            pokemons.value = data.pokemons;
            stats.value = data.stats;
            moves.value = data.moves;

            const filterPokemonNameValue = url.searchParams.get('pokemonName');
            const filterMoveNameValue = url.searchParams.get('moveName');
            const filterMoveDescriptionValue = url.searchParams.get('moveDescription');
            if (filterPokemonNameValue) {
                filterPokemonName.value = filterPokemonNameValue;
            }
            if (filterMoveNameValue) {
                filterMoveName.value = filterMoveNameValue;
            }
            if (filterMoveDescriptionValue && versionGroup.value.hasMoveDescriptions) {
                filterMoveDescription.value = filterMoveDescriptionValue;
            }
        };
        loadData();

        const hoverDamageDealt = ref(null);
        const onDamageDealtHover = function(multiplier) {
            hoverDamageDealt.value = multiplier;
        };
        const onDamageDealtUnhover = function() {
            hoverDamageDealt.value = null;
        };

        const hoverDamageTaken = ref(null);
        const onDamageTakenHover = function(multiplier) {
            hoverDamageTaken.value = multiplier;
        };
        const onDamageTakenUnhover = function() {
            hoverDamageTaken.value = null;
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            queryParams,
            type,
            types,
            hoverDamageDealt,
            damageDealt,
            onDamageDealtHover,
            onDamageDealtUnhover,
            hoverDamageTaken,
            damageTaken,
            onDamageTakenHover,
            onDamageTakenUnhover,
            pokemons,
            stats,
            filterPokemonName,
            moves,
            filterMoveName,
            filterMoveDescription,
        };
    },
});

app.mount('#app');
