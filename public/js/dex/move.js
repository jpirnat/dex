const { createApp, ref, computed } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import DexMoveMethodPokemons from '../components/dex-move-method-pokemons.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        DexMoveMethodPokemons,
    },
    directives: {
        tooltip: vTooltip,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const breadcrumbs = ref([]);
        const versionGroups = ref([]);

        const versionGroup = ref({});
        const move = ref({});
        const types = ref([]);
        const damageDealt = ref({});
        const statChanges = ref([]);
        const flags = ref([]);
        const methods = ref([]);
        const learnsetVgs = ref([]);
        const stats = ref([]);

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
            move.value = data.move;
            statChanges.value = data.statChanges;
            types.value = data.types;
            damageDealt.value = data.damageDealt;
            flags.value = data.flags;
            methods.value = data.methods;
            learnsetVgs.value = data.learnsetVgs;
            stats.value = data.stats;
        };
        loadData();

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

        const showOtherDetails = computed(function() {
            return move.value.minHits > 0
                || move.value.infliction
                || move.value.minTurns > 0
                || move.value.critRate > 0
                || move.value.flinchPercent > 0
                || move.value.recoilPercent !== 0
                || move.value.healPercent !== 0
                || statChanges.value.length > 0
                ;
        });

        const hoverDamageDealt = ref(null);
        const onDamageDealtHover = function(multiplier) {
            hoverDamageDealt.value = multiplier;
        };
        const onDamageDealtUnhover = function() {
            hoverDamageDealt.value = null;
        };

        const hasMultipleGens = computed(function() {
            return new Set(learnsetVgs.value.map(vg => vg.generationId)).size > 1;
        });

        const oJson = window.localStorage.getItem('dexMoveShowOtherGens') ?? 'false';
        const oParsed = JSON.parse(oJson);
        const showOtherGens = ref(oParsed);

        const toggleOtherGens = function() {
            showOtherGens.value = !showOtherGens.value;
            window.localStorage.setItem('dexMoveShowOtherGens', showOtherGens.value);
        };

        const visibleVersionGroups = computed(function() {
            if (showOtherGens.value) {
                return learnsetVgs.value;
            }

            return learnsetVgs.value.filter(vg => vg.generationId === versionGroup.value.generationId);
        });

        const visibleMethods = computed(function() {
            if (showOtherGens.value) {
                return methods.value;
            }

            return methods.value.filter(m => {
                return visibleVersionGroups.value.some(vg => m.pokemons.some(p => vg.identifier in p.vgData));
            });
        });

        return {
            isFirstLoadComplete,
            breadcrumbs,
            versionGroups,
            versionGroup,
            move,
            powerText,
            accuracyText,
            showOtherDetails,
            statChanges,
            types,
            damageDealt,
            hoverDamageDealt,
            onDamageDealtHover,
            onDamageDealtUnhover,
            flags,
            stats,
            visibleMethods,
            hasMultipleGens,
            showOtherGens,
            toggleOtherGens,
            visibleVersionGroups,
        };
    },
});

app.mount('#app');
