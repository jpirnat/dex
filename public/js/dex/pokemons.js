const { createApp, ref, computed } = Vue;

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
        const pokemons = ref([]);
        const stats = ref([]);

        const filterName = ref('');

        const queryParams = computed(function() {
            if (filterName.value) {
                return `?name=${encodeURIComponent(filterName.value)}`;
            }

            return '';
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

            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            pokemons.value = data.pokemons;
            stats.value = data.stats;

            const filterNameValue = url.searchParams.get('name');
            if (filterNameValue) {
                filterName.value = filterNameValue;
            }
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            queryParams,
            pokemons,
            stats,
            filterName,
        };
    },
});

app.mount('#app');
