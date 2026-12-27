const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            breadcrumbs: [],

            years: [],
        };
    },
    async created() {
        const response = await fetch('/data/battle-data', {
            credentials: 'same-origin',
        });
        const json = await response.json();

        this.isFirstLoadComplete = true;

        if (!json.data) {
            return;
        }

        const data = json.data;

        this.breadcrumbs = data.breadcrumbs;
        this.years = data.years;

        document.title = data.title;
    },
});

app.mount('#app');
