const { createApp, ref } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPokemonsTable from '../components/dex-pokemons-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPokemonsTable,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const ability = ref({});
        const flags = ref([]);
        const pokemons = ref([]);
        const stats = ref([]);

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
            ability.value = data.ability;
            flags.value = data.flags;
            pokemons.value = data.pokemons;
            stats.value = data.stats;
        };
        loadData();

        const filterName = ref('');

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            ability,
            flags,
            pokemons,
            stats,
            filterName,
        };
    },
});

app.mount('#app');
