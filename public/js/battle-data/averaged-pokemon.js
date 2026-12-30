const { createApp } = Vue;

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
    data() {
        return {
            isFirstLoadComplete: false,

            format: {},
            versionGroup: {},
            breadcrumbs: [],
            ratings: [],
            rating: 0,
            startMonth: {},
            endMonth: {},

            pokemon: {},
            stats: [],
            abilities: [],
            items: [],
            moves: [],
        };
    },
    async created() {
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

        this.isFirstLoadComplete = true;

        document.title = data.title;
        this.format = data.format;
        this.versionGroup = data.versionGroup;
        this.breadcrumbs = data.breadcrumbs;
        this.ratings = data.ratings;
        this.rating = data.rating;
        this.startMonth = data.startMonth;
        this.endMonth = data.endMonth;

        this.pokemon = data.pokemon;
        this.stats = data.stats;
        this.abilities = data.abilities;
        this.items = data.items;
        this.moves = data.moves;
    },
});

app.mount('#app');
