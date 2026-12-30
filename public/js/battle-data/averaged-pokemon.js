const { createApp, ref } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import AveragedPokemonAbilities from '../components/averaged-pokemon-abilities.js';
import AveragedPokemonItems from '../components/averaged-pokemon-items.js';
import AveragedPokemonMoves from '../components/averaged-pokemon-moves.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        AveragedPokemonAbilities,
        AveragedPokemonItems,
        AveragedPokemonMoves,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const format = ref({});
        const versionGroup = ref({});
        const breadcrumbs = ref([]);
        const ratings = ref([]);
        const rating = ref(0);
        const startMonth = ref({});
        const endMonth = ref({});

        const pokemon = ref({});
        const stats = ref([]);
        const abilities = ref([]);
        const items = ref([]);
        const moves = ref([]);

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
            format.value = data.format;
            versionGroup.value = data.versionGroup;
            breadcrumbs.value = data.breadcrumbs;
            ratings.value = data.ratings;
            rating.value = data.rating;
            startMonth.value = data.startMonth;
            endMonth.value = data.endMonth;

            pokemon.value = data.pokemon;
            stats.value = data.stats;
            abilities.value = data.abilities;
            items.value = data.items;
            moves.value = data.moves;
        };
        loadData();

        return {
            isFirstLoadComplete,
            format,
            versionGroup,
            breadcrumbs,
            ratings,
            rating,
            startMonth,
            endMonth,
            pokemon,
            stats,
            abilities,
            items,
            moves,
        };
    },
});

app.mount('#app');
