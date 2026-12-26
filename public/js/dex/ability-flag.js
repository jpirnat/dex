const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexAbilitiesTable from '../components/dex-abilities-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexAbilitiesTable,
    },
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            versionGroup: {},
            breadcrumbs: [],
            versionGroups: [],
            flag: {},
            abilities: [],

            filterName: '',
            filterDescription: '',

            currentPage: 1,
            itemsPerPage: 10,
        };
    },
    computed: {
        queryParams() {
            const queryParams = [];

            if (this.filterName) {
                queryParams.push(`name=${encodeURIComponent(this.filterName)}`);
            }
            if (this.filterDescription) {
                queryParams.push(`description=${encodeURIComponent(this.filterDescription)}`);
            }

            return queryParams.length > 0
                ? '?' + queryParams.join('&')
                : '';
        },
        filteredAbilities() {
            let filteredAbilities = this.abilities;

            if (this.filterName) {
                filteredAbilities = filteredAbilities.filter(a => a.name.toLowerCase().includes(
                    this.filterName.toLowerCase()
                ));
            }

            if (this.filterDescription) {
                filteredAbilities = filteredAbilities.filter(a => a.description.toLowerCase().includes(
                    this.filterDescription.toLowerCase()
                ));
            }

            return filteredAbilities;
        },
        paginatedAbilities() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            return this.filteredAbilities.slice(start, end);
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
        this.flag = data.flag;
        this.abilities = data.abilities;

        const filterName = url.searchParams.get('name');
        const filterDescription = url.searchParams.get('description');
        if (filterName) {
            this.filterName = filterName;
        }
        if (filterDescription) {
            this.filterDescription = filterDescription;
        }
    },
});

app.mount('#app');
