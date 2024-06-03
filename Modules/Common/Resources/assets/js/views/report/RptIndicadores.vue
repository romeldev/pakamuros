<template>
    <v-card>
        <v-card-title>
            <v-row dense>
                <v-col cols="12" md="3" v-for="(item, idx) in _itemsGroup" :key="idx">
                    <v-select v-model="selected" :items="item" :label="idx" item-text="Descripcion"
                        item-value="IdIndicador" outlined dense>
                    </v-select>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" class="text-center">
                    <div v-if="_itemSelected" v-html="_itemSelected.html"></div>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => ({
        items: [],
        selected: null,
    }),
    mounted() {
        this.meta();
    },
    computed: {
        _itemsGroup() {
            return this.items.reduce((acc, item) => {
                if (!acc[item.tipo.Descripcion]) {
                    acc[item.tipo.Descripcion] = [];
                }
                acc[item.tipo.Descripcion].push(item);
                return acc;
            }, {});
        },
        _itemSelected() {
            return this.items.find(item => item.IdIndicador === this.selected);
        }
    },
    methods: {
        async meta() {
            try {
                let params = new Object();
                params.params = {
                    'service': 'metaIndicadores',
                }
                let { data } = await axios.get('/common', params);
                this.items = data.indicadores;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
    },
}
</script>
<style scoped>
iframe {
    width: calc(100vw - 80px) !important;
    height: calc(100vh - 80px) !important;
    border: none !important;
}
</style>
