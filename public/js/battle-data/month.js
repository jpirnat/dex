const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    data() {
        return {
            loading: true,
            isFirstLoadComplete: false,

            breadcrumbs: [],
            prevMonth: {},
            thisMonth: {},
            nextMonth: {},

            generations: [],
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

        this.breadcrumbs = data.breadcrumbs;
        this.prevMonth = data.prevMonth;
        this.thisMonth = data.thisMonth;
        this.nextMonth = data.nextMonth;
        this.generations = data.generations;

        document.title = data.title;
    },
});

app.mount('#app');
