const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            versionGroup: {},
            breadcrumbs: [],
            versionGroups: [],
            eggGroups: [],
        };
    },
    async created() {
        const url = new URL(window.location);

        const response = await fetch('/data' + url.pathname, {
            credentials: 'same-origin',
        });
        const json = await response.json();

        this.isFirstLoadComplete = true;

        if (!json.data) {
            return;
        }

        const data = json.data;

        this.versionGroup = data.versionGroup;
        this.breadcrumbs = data.breadcrumbs;
        this.versionGroups = data.versionGroups;
        this.eggGroups = data.eggGroups;
    },
});

app.mount('#app');
