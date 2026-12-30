const { createApp, ref } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const years = ref([]);

        const loadData = async function() {
            const response = await fetch('/data/battle-data', {
                credentials: 'same-origin',
            });
            const json = await response.json();

            isFirstLoadComplete.value = true;

            if (!json.data) {
                return;
            }

            const data = json.data;

            breadcrumbs.value = data.breadcrumbs;
            years.value = data.years;
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            years,
        };
    },
});

app.mount('#app');
