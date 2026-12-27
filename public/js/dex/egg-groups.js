const { createApp, ref } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const eggGroups = ref([]);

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

            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            eggGroups.value = data.eggGroups;
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            eggGroups,
        };
    },
});

app.mount('#app');
