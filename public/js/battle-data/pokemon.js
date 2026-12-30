const { createApp } = Vue;

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';
import DexTypeLink from '../components/dex-type-link.js';
import StatsPokemonAbilities from '../components/stats-pokemon-abilities.js';
import StatsPokemonItems from '../components/stats-pokemon-items.js';
import StatsPokemonSpreads from '../components/stats-pokemon-spreads.js';
import StatsPokemonMoves from '../components/stats-pokemon-moves.js';
import StatsPokemonTeraTypes from '../components/stats-pokemon-tera-types.js';
import StatsPokemonTeammates from '../components/stats-pokemon-teammates.js';
import StatsPokemonCounters from '../components/stats-pokemon-counters.js';
import DexChartDrawer from '../components/dex-chart-drawer.js';


const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        DexBreadcrumbs,
        DexTypeLink,
        StatsPokemonAbilities,
        StatsPokemonItems,
        StatsPokemonSpreads,
        StatsPokemonMoves,
        StatsPokemonTeraTypes,
        StatsPokemonTeammates,
        StatsPokemonCounters,
        DexChartDrawer,
    },
    directives: {
        tooltip: vTooltip,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            format: {},
            versionGroup: {},
            breadcrumbs: [],
            prevMonth: {},
            thisMonth: {},
            nextMonth: {},
            ratings: [],
            rating: 0,
            prevRank: {},
            nextRank: {},

            pokemon: {},
            stats: [],
            rawCount: null,
            averageWeight: null,
            viabilityCeiling: null,
            abilities: [],
            items: [],
            spreads: [],
            moves: [],
            teraTypes: [],
            teammates: [],
            counters: [],
            months: [],

            start: '',
            end: '',
        };
    },
    async created() {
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

        this.isFirstLoadComplete = true;

        document.title = data.title;
        this.format = data.format;
        this.versionGroup = data.versionGroup;
        this.breadcrumbs = data.breadcrumbs;
        this.prevMonth = data.prevMonth;
        this.thisMonth = data.thisMonth;
        this.nextMonth = data.nextMonth;
        this.ratings = data.ratings;
        this.rating = data.rating;
        this.prevRank = data.prevRank;
        this.nextRank = data.nextRank;

        this.pokemon = data.pokemon;
        this.stats = data.stats;
        this.rawCount = data.rawCount;
        this.averageWeight = data.averageWeight;
        this.viabilityCeiling = data.viabilityCeiling;
        this.abilities = data.abilities;
        this.items = data.items;
        this.spreads = data.spreads;
        this.moves = data.moves;
        this.teraTypes = data.teraTypes;
        this.teammates = data.teammates;
        this.counters = data.counters;
        this.months = data.months;

        this.start = data.thisMonth.value;
        this.end = data.thisMonth.value;
    },
    methods: {
        addChartLine(line) {
            this.$refs.chart.addLine(line);
        },
        goToAveraged() {
            window.location.assign(`/battle-data/${this.start}-to-${this.end}/${this.format.identifier}/${this.rating}/pokemon/${this.pokemon.identifier}`);
        },
    },
});

app.mount('#app');
