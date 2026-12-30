const { createApp, ref, useTemplateRef } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import BattleDataPokemonAbilities from '../components/battle-data-pokemon-abilities.js';
import BattleDataPokemonItems from '../components/battle-data-pokemon-items.js';
import BattleDataPokemonSpreads from '../components/battle-data-pokemon-spreads.js';
import BattleDataPokemonMoves from '../components/battle-data-pokemon-moves.js';
import BattleDataPokemonTeraTypes from '../components/battle-data-pokemon-tera-types.js';
import BattleDataPokemonTeammates from '../components/battle-data-pokemon-teammates.js';
import BattleDataPokemonCounters from '../components/battle-data-pokemon-counters.js';
import DexChartDrawer from '../components/dex-chart-drawer.js';


const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        BattleDataPokemonAbilities,
        BattleDataPokemonItems,
        BattleDataPokemonSpreads,
        BattleDataPokemonMoves,
        BattleDataPokemonTeraTypes,
        BattleDataPokemonTeammates,
        BattleDataPokemonCounters,
        DexChartDrawer,
    },
    directives: {
        tooltip: vTooltip,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const format = ref({});
        const versionGroup = ref({});
        const breadcrumbs = ref([]);
        const prevMonth = ref(null);
        const thisMonth = ref({});
        const nextMonth = ref(null);
        const ratings = ref([]);
        const rating = ref(0);
        const prevRank = ref(null);
        const nextRank = ref(null);
        const pokemon = ref({});
        const stats = ref([]);
        const rawCount = ref(null);
        const averageWeight = ref(null);
        const viabilityCeiling = ref(null);
        const abilities = ref([]);
        const items = ref([]);
        const spreads = ref([]);
        const moves = ref([]);
        const teraTypes = ref([]);
        const teammates = ref([]);
        const counters = ref([]);
        const months = ref([]);

        const chart = useTemplateRef('chart');
        const addChartLine = function(line) {
            chart.value.addLine(line);
        };

        const start = ref('');
        const end = ref('');
        const goToAveraged = function() {
            window.location.assign(`/battle-data/${start.value}-to-${end.value}/${format.value.identifier}/${rating.value}/pokemon/${pokemon.value.identifier}`);
        };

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
            format.value = data.format;
            versionGroup.value = data.versionGroup;
            breadcrumbs.value = data.breadcrumbs;
            prevMonth.value = data.prevMonth;
            thisMonth.value = data.thisMonth;
            nextMonth.value = data.nextMonth;
            ratings.value = data.ratings;
            rating.value = data.rating;
            prevRank.value = data.prevRank;
            nextRank.value = data.nextRank;

            pokemon.value = data.pokemon;
            stats.value = data.stats;
            rawCount.value = data.rawCount;
            averageWeight.value = data.averageWeight;
            viabilityCeiling.value = data.viabilityCeiling;
            abilities.value = data.abilities;
            items.value = data.items;
            spreads.value = data.spreads;
            moves.value = data.moves;
            teraTypes.value = data.teraTypes;
            teammates.value = data.teammates;
            counters.value = data.counters;
            months.value = data.months;

            start.value = data.thisMonth.value;
            end.value = data.thisMonth.value;
        };
        loadData();

        return {
            isFirstLoadComplete,
            format,
            versionGroup,
            breadcrumbs,
            prevMonth,
            thisMonth,
            nextMonth,
            ratings,
            rating,
            prevRank,
            nextRank,
            pokemon,
            stats,
            rawCount,
            averageWeight,
            viabilityCeiling,
            abilities,
            items,
            spreads,
            moves,
            teraTypes,
            teammates,
            counters,
            months,
            addChartLine,
            start,
            end,
            goToAveraged,
        };
    },
});

app.mount('#app');
