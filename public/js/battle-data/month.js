const { createApp, ref } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const prevMonth = ref(null);
        const thisMonth = ref({});
        const nextMonth = ref(null);
        const generations = ref([]);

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

            isFirstLoadComplete.value = true;

            document.title = data.title;
            breadcrumbs.value = data.breadcrumbs;
            prevMonth.value = data.prevMonth;
            thisMonth.value = data.thisMonth;
            nextMonth.value = data.nextMonth;
            generations.value = data.generations;
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            prevMonth,
            thisMonth,
            nextMonth,
            generations,
        };
    },
});

app.mount('#app');
