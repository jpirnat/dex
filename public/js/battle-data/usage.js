const { createApp, ref, computed, watch, useTemplateRef } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPagination from '../components/dex-pagination.js';
import DexChartDrawer from '../components/dex-chart-drawer.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPagination,
        DexChartDrawer,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const format = ref({});
        const breadcrumbs = ref([]);
        const prevMonth = ref(null);
        const thisMonth = ref({});
        const nextMonth = ref(null);
        const ratings = ref([]);
        const rating = ref(0);
        const showLeadsLink = ref(false);
        const myFormat = ref('');
        const myRating = ref(0);
        const speedName = ref('');
        const pokemons = ref([]);
        const months = ref([]);

        const showSaveAsDefaultFormat = computed(function() {
            return format.value.identifier !== myFormat.value
                || rating.value !== myRating.value;
        });
        const saveAsDefaultFormat = function() {
            const formatIdentifier = format.value.identifier;
            const formatName = format.value.name;

            const date = new Date();
            date.setFullYear(date.getFullYear() + 5);
            const expires = date.toUTCString();

            document.cookie = `format=${formatIdentifier}; path=/; expires=${expires}`;
            document.cookie = `rating=${rating.value}; path=/; expires=${expires}`;

            Swal.fire({
                icon: 'success',
                html: `${formatName} [${rating.value}] has been saved as your default format. `
                    + '<a href="/battle-data/current" target="_blank">Current Battle Data</a> will '
                    + `now always lead to the latest data for ${formatName} [${rating.value}].`
            });

            myFormat.value = formatIdentifier;
            myRating.value = rating.value;
        };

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

        const showMovesetLink = function(pokemon) {
            return pokemon.usagePercent >= .01;
        };

        const chart = useTemplateRef('chart');
        const addChartLine = function(pokemon) {
            chart.value.addLine({
                type: 'usage',
                format: format.value.identifier,
                rating: rating.value,
                pokemon: pokemon.identifier,
            });
        };

        const start = ref('');
        const end = ref('');
        const goToAveraged = function() {
            window.location.assign(`/battle-data/${start.value}-to-${end.value}/${format.value.identifier}/${rating.value}${queryParams.value}`);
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
            prevMonth.value = data.prevMonth;
            thisMonth.value = data.thisMonth;
            nextMonth.value = data.nextMonth;
            ratings.value = data.ratings;
            rating.value = data.rating;
            showLeadsLink.value = data.showLeadsLink;
            myFormat.value = data.myFormat;
            myRating.value = parseInt(data.myRating);
            speedName.value = data.speedName;
            pokemons.value = data.pokemons;
            months.value = data.months;

            const name = url.searchParams.get('name');
            if (name) {
                filterName.value = name;
            }

            start.value = data.thisMonth.value;
            end.value = data.thisMonth.value;
        };
        loadData();

        return {
            isFirstLoadComplete,
            format,
            breadcrumbs,
            prevMonth,
            thisMonth,
            nextMonth,
            ratings,
            rating,
            showLeadsLink,
            speedName,
            months,
            showSaveAsDefaultFormat,
            saveAsDefaultFormat,
            filterName,
            queryParams,
            filteredPokemons,
            currentPage,
            itemsPerPage,
            paginatedPokemons,
            sortColumn,
            sortDirection,
            sortBy,
            showMovesetLink,
            addChartLine,
            start,
            end,
            goToAveraged,
        };
    },
});

app.mount('#app');
