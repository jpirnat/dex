const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import DexPokemonMoves from '../components/dex-pokemon-moves.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        DexPokemonMoves,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const pokemon = ref({});
        const locale = ref('');
        const stats = ref([]);
        const types = ref([]);
        const abilitiesDamageTaken = ref({});
        const damageTakenAbilities = ref([]);
        const breedingPartnersSearchUrl = ref('');
        const evolutionTableRows = ref([]);
        const categories = ref([]);
        const methods = ref([]);
        const learnsetVgs = ref([]);

        const hoverDamageTaken = ref(null);
        const damageTakenAbility = ref('none');

        const damageTaken = computed(function() {
            return abilitiesDamageTaken.value[damageTakenAbility.value];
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
            pokemon.value = data.pokemon;
            locale.value = data.locale;
            stats.value = data.stats;
            types.value = data.types;
            abilitiesDamageTaken.value = data.damageTaken;
            damageTakenAbilities.value = data.damageTakenAbilities;
            breedingPartnersSearchUrl.value = data.breedingPartnersSearchUrl;
            evolutionTableRows.value = data.evolutionTableRows;
            categories.value = data.categories;
            methods.value = data.methods;
            learnsetVgs.value = data.learnsetVgs;

            // If the Pokémon's only ability gives it unique type matchups,
            // default to that ability in the matchups shown.
            if (damageTakenAbilities.value.length === 2 && pokemon.value.abilities.length === 1) {
                damageTakenAbility.value = damageTakenAbilities.value[0].identifier;
            }
        };
        loadData();

        const onDamageTakenHover = function(multiplier) {
            hoverDamageTaken.value = multiplier;
        };
        const onDamageTakenUnhover = function() {
            hoverDamageTaken.value = null;
        };
        const formatNumber = function(number) {
            return new Intl.NumberFormat(locale.value.replace('_', '-')).format(number);
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            pokemon,
            stats,
            types,
            damageTaken,
            damageTakenAbilities,
            hoverDamageTaken,
            damageTakenAbility,
            breedingPartnersSearchUrl,
            evolutionTableRows,
            categories,
            methods,
            learnsetVgs,
            onDamageTakenHover,
            onDamageTakenUnhover,
            formatNumber,
        };
    },
});

app.mount('#app');
