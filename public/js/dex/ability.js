const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPokemonsTable from '../components/dex-pokemons-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPokemonsTable,
    },
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            versionGroup: {},
            breadcrumbs: [],
            versionGroups: [],
            ability: {},
            flags: [],
            pokemons: [],
            showAbilities: true,
            stats: [],

            filterName: '',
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
        this.versionGroup = data.versionGroup;
        this.breadcrumbs = data.breadcrumbs;
        this.versionGroups = data.versionGroups;
        this.ability = data.ability;
        this.flags = data.flags;
        this.pokemons = data.pokemons;
        this.showAbilities = data.showAbilities;
        this.stats = data.stats;

        document.title = data.title;
    },
});

app.mount('#app');
