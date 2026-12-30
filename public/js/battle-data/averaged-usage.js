const { createApp, ref, computed, watch } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPagination from '../components/dex-pagination.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPagination,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const format = ref({});
        const breadcrumbs = ref([]);
        const ratings = ref([]);
        const rating = ref(0);
        const startMonth = ref({});
        const endMonth = ref({});
        const showLeadsLink = ref(false);
        const pokemons = ref([]);

        const filterName = ref('');
        const queryParams = computed(function() {
            if (filterName.value) {
                return `?name=${encodeURIComponent(filterName.value)}`;
            }

            return '';
        });
        const filteredPokemons = computed(function() {
            let results = pokemons.value;

            const name = filterName.value.toLowerCase();
            if (name) {
                results = results.filter(p => p.name.toLowerCase().includes(name));
            }

            return results;
        });

        const currentPage = ref(1);
        const itemsPerPage = 20;
        const paginatedPokemons = computed(function() {
            const start = (currentPage.value - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            return filteredPokemons.value.slice(start, end);
        });
        watch(filterName, function() {
            currentPage.value = 1;
        });

        const sortColumn = ref('');
        const sortDirection = ref('');
        const sortBy = function(column, defaultDirection) {
            if (sortColumn.value !== column) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = column;
                sortDirection.value = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            // Do the sort.
            pokemons.value.sort((a, b) => {
                if (a[column] < b[column]) { return -1 * modifier; }
                if (a[column] > b[column]) { return +1 * modifier; }
                return 0;
            });
        };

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
            breadcrumbs.value = data.breadcrumbs;
            ratings.value = data.ratings;
            rating.value = data.rating;
            startMonth.value = data.startMonth;
            endMonth.value = data.endMonth;
            showLeadsLink.value = data.showLeadsLink;
            pokemons.value = data.pokemons;

            const name = url.searchParams.get('name');
            if (name) {
                filterName.value = name;
            }
        };
        loadData();

        return {
            isFirstLoadComplete,
            format,
            breadcrumbs,
            ratings,
            rating,
            startMonth,
            endMonth,
            showLeadsLink,
            filterName,
            queryParams,
            filteredPokemons,
            currentPage,
            itemsPerPage,
            paginatedPokemons,
            sortColumn,
            sortDirection,
            sortBy,
        };
    },
});

app.mount('#app');
