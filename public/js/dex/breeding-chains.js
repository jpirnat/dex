import { createApp, ref } from 'vue';

import DexBreadcrumbs from '../components/dex-breadcrumbs.js';

import { vTooltip, options } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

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

        const pokemon = ref({});
        const move = ref({});
        const chains = ref([]);

        const loadData = async function() {
            const url = new URL(window.location);

            const response = await fetch('/data' + url.pathname);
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

            pokemon.value = data.pokemon;
            move.value = data.move;
            chains.value = data.chains;
        };
        loadData();

        const toggleChain = function(chain) {
            chain.show = !chain.show;
        };

        return {
            isFirstLoadComplete,
            breadcrumbs,
            pokemon,
            move,
            chains,
            toggleChain,
        };
    },
});

app.mount('#app');
