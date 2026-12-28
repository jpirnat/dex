const { createApp, ref, computed, watch } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
    },
    directives: {
        tooltip: vTooltip,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const types = ref([]);
        const multipliers = ref([]);

        const hoverAttackingType = ref(null);
        const hoverDefendingType = ref(null);
        const onMatchupHover = function(attackingType, defendingType) {
            hoverAttackingType.value = attackingType.identifier;
            hoverDefendingType.value = defendingType.identifier;
        };
        const onMatchupUnhover = function() {
            hoverAttackingType.value = null;
            hoverDefendingType.value = null;
        };

        const toggleAttackingTypes = ref([]);
        const selectAllAttacking = function() {
            toggleAttackingTypes.value = types.value.map(t => t.identifier);
        };
        const unselectAllAttacking = function() {
            toggleAttackingTypes.value = [];
        };

        const toggleDefendingTypes = ref([]);
        const selectAllDefending = function() {
            toggleDefendingTypes.value = types.value.map(t => t.identifier);
        };
        const unselectAllDefending = function() {
            toggleDefendingTypes.value = [];
        };

        const attackingTypes = computed(function() {
            if (toggleAttackingTypes.value.length === 0) {
                return types.value;
            }
            return types.value.filter(t => toggleAttackingTypes.value.includes(t.identifier));
        });
        const defendingTypes = computed(function() {
            if (toggleDefendingTypes.value.length === 0) {
                return types.value;
            }
            return types.value.filter(t => toggleDefendingTypes.value.includes(t.identifier));
        });
        const updateUrl = function() {
            const url = new URL(window.location);
            history.replaceState({}, document.title, url.pathname + queryParams.value);
        };
        watch(attackingTypes, updateUrl);
        watch(defendingTypes, updateUrl);

        const joinCharacter = '.';
        const queryParams = computed(function() {
            const queryParams = [];

            if (attackingTypes.value.length < types.value.length) {
                const attackingJoined = attackingTypes.value.map(t => t.identifier).join(joinCharacter);
                queryParams.push(`attacking=${attackingJoined}`);
            }
            if (defendingTypes.value.length < types.value.length) {
                const defendingJoined = defendingTypes.value.map(t => t.identifier).join(joinCharacter);
                queryParams.push(`defending=${defendingJoined}`);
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

            breadcrumbs.value = data.breadcrumbs;
            versionGroups.value = data.versionGroups;

            versionGroup.value = data.versionGroup;
            types.value = data.types;
            multipliers.value = data.multipliers;

            const attackingJoined = url.searchParams.get('attacking');
            if (attackingJoined) {
                toggleAttackingTypes.value = attackingJoined.split(joinCharacter);
            } else {
                toggleAttackingTypes.value = types.value.map(t => t.identifier);
            }

            const defendingJoined = url.searchParams.get('defending');
            if (defendingJoined) {
                toggleDefendingTypes.value = defendingJoined.split(joinCharacter);
            } else {
                toggleDefendingTypes.value = types.value.map(t => t.identifier);
            }
        };
        loadData();

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            queryParams,
            defendingTypes,
            attackingTypes,
            hoverAttackingType,
            hoverDefendingType,
            multipliers,
            onMatchupHover,
            onMatchupUnhover,

            types,
            toggleAttackingTypes,
            selectAllAttacking,
            unselectAllAttacking,
            toggleDefendingTypes,
            selectAllDefending,
            unselectAllDefending,
        };
    },
});

app.mount('#app');
