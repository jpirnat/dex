const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
    },
    directives: {
        tooltip: vTooltip,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const machines = ref([]);

        const filterItemName = ref('');
        const filterMoveName = ref('');
        const filterMoveDescription = ref('');
        const filteredMachines = computed(function() {
            let filteredMachinesValue = machines.value;

            const filterItemNameValue = filterItemName.value.toLowerCase();
            if (filterItemName.value) {
                filteredMachinesValue = filteredMachinesValue.filter(m => {
                    const itemName = m.item.name.toLowerCase();
                    return itemName.includes(filterItemNameValue);
                });
            }

            const filterMoveNameValue = filterMoveName.value.toLowerCase();
            if (filterMoveName.value) {
                filteredMachinesValue = filteredMachinesValue.filter(m => {
                    const moveName = m.move.name.toLowerCase();
                    return moveName.includes(filterMoveNameValue);
                });
            }

            const filterMoveDescriptionValue = filterMoveDescription.value.toLowerCase();
            if (filterMoveDescription.value) {
                filteredMachinesValue = filteredMachinesValue.filter(m => {
                    const moveDescription = m.move.description.toLowerCase();
                    return moveDescription.includes(filterMoveDescriptionValue);
                });
            }

            return filteredMachinesValue;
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
            machines.value = data.machines;
        };
        loadData();

        const sortColumn = ref('');
        const sortDirection = ref('');
        const sortBy = function(column, defaultDirection, sortValueCallback) {
            if (sortColumn.value !== column) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = column;
                sortDirection.value = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            // Do the sort.
            machines.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

        const powerText = function(move) {
            if (move.power === 0) {
                return '—'; // em dash
            }
            if (move.power === 1) {
                return '*';
            }
            return move.power;
        };

        const accuracyText = function(move) {
            if (move.accuracy === 101) {
                return '—'; // em dash
            }
            return move.accuracy + '%';
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            filterItemName,
            filterMoveName,
            filterMoveDescription,
            sortBy,
            sortColumn,
            sortDirection,
            filteredMachines,
            powerText,
            accuracyText,
        };
    },
});

app.mount('#app');
