const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexMovesTable from '../components/dex-moves-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexMovesTable,
    },
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            versionGroup: {},
            breadcrumbs: [],
            versionGroups: [],
            moves: [],
            flags: [],

            filterName: '',
            filterDescription: '',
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
        this.moves = data.moves;
        this.flags = data.flags;

        const filterName = url.searchParams.get('name');
        const filterDescription = url.searchParams.get('description');
        if (filterName) {
            this.filterName = filterName;
        }
        if (filterDescription && this.versionGroup.hasMoveDescriptions) {
            this.filterDescription = filterDescription;
        }
    },
});

app.mount('#app');
