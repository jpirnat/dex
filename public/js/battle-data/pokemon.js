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
            loading: true,
            isFirstLoadComplete: false,

            format: {},
            rating: 0,
            pokemon: {},

            breadcrumbs: [],
            prevMonth: {},
            thisMonth: {},
            nextMonth: {},
            ratings: [],
            prevRank: {},
            thisRank: {},
            nextRank: {},

            versionGroup: {},
            generation: {},
            stats: [],
            rawCount: null,
            averageWeight: null,
            viabilityCeiling: null,

            showAbilities: false,
            showItems: false,
            showTeraTypes: false,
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
        })
        .then(response => response.json());

        this.loading = false;
        this.isFirstLoadComplete = true;

        if (!response.data) {
            return;
        }

        const data = response.data;

        this.format = data.format;
        this.rating = data.rating;
        this.pokemon = data.pokemon;

        this.breadcrumbs = data.breadcrumbs;
        this.prevMonth = data.prevMonth;
        this.thisMonth = data.thisMonth;
        this.nextMonth = data.nextMonth;
        this.ratings = data.ratings;
        this.prevRank = data.prevRank;
        this.thisRank = data.thisRank;
        this.nextRank = data.nextRank;

        this.versionGroup = data.versionGroup;
        this.generation = data.generation;
        this.stats = data.stats;
        this.rawCount = data.rawCount;
        this.averageWeight = data.averageWeight;
        this.viabilityCeiling = data.viabilityCeiling;

        this.showAbilities = data.showAbilities;
        this.showItems = data.showItems;
        this.showTeraTypes = data.showTeraTypes;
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

        document.title = data.title;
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
