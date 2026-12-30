const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPagination from '../components/dex-pagination.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPagination,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            format: {},
            breadcrumbs: [],
            ratings: [],
            rating: 0,
            startMonth: {},
            endMonth: {},
            showLeadsLink: false,
            pokemons: [],

            filterName: '',

            currentPage: 1,
            itemsPerPage: 20,

            sortColumn: '',
            sortDirection: '',
        };
    },
    computed: {
        queryParams() {
            if (this.filterName) {
                return `?name=${encodeURIComponent(this.filterName)}`;
            }

            return '';
        },
        filteredPokemons() {
            let filteredPokemons = this.pokemons;

            if (this.filterName) {
                filteredPokemons = filteredPokemons.filter(p => p.name.toLowerCase().includes(
                    this.filterName.toLowerCase()
                ));
            }

            return filteredPokemons;
        },
        paginatedPokemons() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            return this.filteredPokemons.slice(start, end);
        },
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
        this.breadcrumbs = data.breadcrumbs;
        this.ratings = data.ratings;
        this.rating = data.rating;
        this.startMonth = data.startMonth;
        this.endMonth = data.endMonth;
        this.showLeadsLink = data.showLeadsLink;
        this.pokemons = data.pokemons;

        const filterName = url.searchParams.get('name');
        if (filterName) {
            this.filterName = filterName;
        }
    },
    methods: {
        sortBy(column, defaultDirection) {
            if (this.sortColumn !== column) {
                // If we're not already sorted by this column, sort in its default direction.
                this.sortColumn = column;
                this.sortDirection = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            }

            const modifier = this.sortDirection === 'asc' ? 1 : -1;

            // Do the sort.
            this.pokemons.sort((a, b) => {
                if (a[column] < b[column]) { return -1 * modifier; }
                if (a[column] > b[column]) { return +1 * modifier; }
                return 0;
            });
        },
    },
    watch: {
        filterName() {
            this.currentPage = 1;
        },
    },
});

app.mount('#app');
