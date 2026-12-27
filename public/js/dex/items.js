const { createApp, ref, computed, watch } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexPagination from '../components/dex-pagination.js';

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexPagination,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const items = ref([]);

        const filterName = ref('');
        const filterDescription = ref('');

        const currentPage = ref(1);
        const itemsPerPage = ref(20);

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

        const filteredItems = computed(function() {
            let filteredItemsValue = items.value;

            const filterNameValue = filterName.value.toLowerCase();
            if (filterNameValue) {
                filteredItemsValue = filteredItemsValue.filter(i => {
                    const name = i.name.toLowerCase();
                    return name.includes(filterNameValue);
                });
            }

            const filterDescriptionValue = filterDescription.value.toLowerCase();
            if (filterDescriptionValue) {
                filteredItemsValue = filteredItemsValue.filter(i => {
                    const description = i.description.toLowerCase();
                    return description.includes(filterDescriptionValue);
                });
            }

            return filteredItemsValue;
        });

        const paginatedItems = computed(function() {
            const start = (currentPage.value - 1) * itemsPerPage.value;
            const end = start + itemsPerPage.value;
            return filteredItems.value.slice(start, end);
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

            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            items.value = data.items;

            const filterNameValue = url.searchParams.get('name');
            const filterDescriptionValue = url.searchParams.get('description');
            if (filterNameValue) {
                filterName.value = filterNameValue;
            }
            if (filterDescriptionValue && versionGroup.value.hasItemDescriptions) {
                filterDescription.value = filterDescriptionValue;
            }
        };
        loadData();

        watch(filterName, function() {
            currentPage.value = 1;
        });
        watch(filterDescription, function() {
            currentPage.value = 1;
        });

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            queryParams,
            currentPage,
            itemsPerPage,
            filterName,
            filterDescription,
            filteredItems,
            paginatedItems,
        };
    },
});

app.mount('#app');
