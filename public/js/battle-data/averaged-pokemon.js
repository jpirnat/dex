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
            loading: true,
            isFirstLoadComplete: false,

            format: {},
            rating: 0,
            pokemon: {},

            breadcrumbs: [],
            startMonth: {},
            endMonth: {},
            ratings: [],

            versionGroup: {},
            generation: {},
            stats: [],

            showAbilities: true,
            showItems: true,
            abilities: [],
            items: [],
            moves: [],
        };
    },
    async created() {
        const url = new URL(window.location);

        const response = await fetch('/data' + url.pathname, {
            credentials: 'same-origin',
        })
        .then(response => response.json());

        this.loading = false;
        this.isFirstLoadComplete = true;

        if (!response.data) {
            return;
        }

        const data = response.data;

        this.format = data.format;
        this.rating = data.rating;
        this.pokemon = data.pokemon;

        this.breadcrumbs = data.breadcrumbs;
        this.startMonth = data.startMonth;
        this.endMonth = data.endMonth;
        this.ratings = data.ratings;

        this.versionGroup = data.versionGroup;
        this.generation = data.generation;
        this.stats = data.stats;

        this.showAbilities = data.showAbilities;
        this.showItems = data.showItems;
        this.abilities = data.abilities;
        this.items = data.items;
        this.moves = data.moves;

        document.title = data.title;
    },
});

app.mount('#app');
