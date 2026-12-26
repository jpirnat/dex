const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import DexPokemonMoves from '../components/dex-pokemon-moves.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        DexPokemonMoves,
    },
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            versionGroup: {},
            breadcrumbs: [],
            versionGroups: [],
            pokemon: {},
            locale: '',
            stats: [],
            types: [],
            abilitiesDamageTaken: {},
            damageTakenAbilities: [],
            breedingPartnersSearchUrl: '',
            evolutionTableRows: [],
            categories: [],
            methods: [],
            learnsetVgs: [],

            hoverDamageTaken: null,
            damageTakenAbility: 'none',
        };
    },
    computed: {
        damageTaken() {
            return this.abilitiesDamageTaken[this.damageTakenAbility];
        },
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
        this.versionGroup = data.versionGroup;
        this.breadcrumbs = data.breadcrumbs;
        this.versionGroups = data.versionGroups;
        this.pokemon = data.pokemon;
        this.locale = data.locale;
        this.stats = data.stats;
        this.types = data.types;
        this.abilitiesDamageTaken = data.damageTaken;
        this.damageTakenAbilities = data.damageTakenAbilities;
        this.breedingPartnersSearchUrl = data.breedingPartnersSearchUrl;
        this.evolutionTableRows = data.evolutionTableRows;
        this.categories = data.categories;
        this.methods = data.methods;
        this.learnsetVgs = data.learnsetVgs;

        document.title = data.title;

        // If the Pokémon's only ability gives it unique type matchups,
        // default to that ability in the matchups shown.
        if (this.damageTakenAbilities.length === 2 && this.pokemon.abilities.length === 1) {
            this.damageTakenAbility = this.damageTakenAbilities[0].identifier;
        }
    },
    methods: {
        onDamageTakenHover(multiplier) {
            this.hoverDamageTaken = multiplier;
        },
        onDamageTakenUnhover() {
            this.hoverDamageTaken = null;
        },
        formatNumber(number) {
            return new Intl.NumberFormat(this.locale.replace('_', '-')).format(number);
        }
    },
});

app.mount('#app');
