const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexAbilitiesTable from '../components/dex-abilities-table.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexAbilitiesTable,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const flag = ref({});
        const abilities = ref([]);

        const filterName = ref('');
        const filterDescription = ref('');

        const queryParams = computed(function() {
            const queryParams = [];

            if (filterName.value) {
                queryParams.push(`name=${encodeURIComponent(filterName.value)}`);
            }
            if (filterDescription.value) {
                queryParams.push(`description=${encodeURIComponent(filterDescription.value)}`);
            }

            return queryParams.length > 0
                ? '?' + queryParams.join('&')
                : '';
        });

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
            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            flag.value = data.flag;
            abilities.value = data.abilities;

            const filterNameValue = url.searchParams.get('name');
            const filterDescriptionValue = url.searchParams.get('description');
            if (filterNameValue) {
                filterName.value = filterNameValue;
            }
            if (filterDescriptionValue) {
                filterDescription.value = filterDescriptionValue;
            }
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            queryParams,
            flag,
            abilities,
            filterName,
            filterDescription,
        };
    },
});

app.mount('#app');
