<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <v-text-field hide-details dense outlined label="N°RECETA" v-mask="'############'"
                append-icon="mdi-file-search-outline" clear-icon="mdi-close-circle" v-model="valueCmp" :loading="loading"
                :background-color="backgroundColor" :clearable="clearable" :readonly="readonly" :disabled="disabled"
                @click:append="openEvent()" @change="$emit('change')" @keydown.enter="$emit('keydown:enter')"
                @click:clear="$emit('click:clear')">
            </v-text-field>
        </template>
        <SearchRecetaFarm @click:close="closeEvent" @selected="handleItem" returnObject :onlyVigente="onlyVigente">
        </SearchRecetaFarm>
    </v-menu>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: [String, Number] },
        clearable: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        onlyVigente: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        enterEvent: { type: Function },
        backgroundColor: { type: String, default: null },
    },
    data: () => ({
        show: false,
    }),
    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
    methods: {
        openEvent() {
            this.show = true;
        },
        closeEvent() {
            this.$emit("click:close");
            this.show = false;
        },
        handleItem(data) {
            this.valueCmp = data.IdReceta;
            this.$emit('handleItem', data)
            this.$emit('change')
            this.show = false;
        },
        async search() {
            if (this.valueCmp) {
                let { data } = await axios.get('/common', {
                    params: {
                        service: 'getRecetaFarm',
                        IdReceta: this.valueCmp,
                    }
                });
                if (data.data.length > 0) {
                    let item = data.data[0]
                    if (this.onlyVigente && !item.Vigente) {
                        this.$toast2('warning', `Esta receta tiene fecha de vigencia ${this.$moment(item.FechaVigencia, 'YYYY-MM-DD HH:mm').format('DD-MM-YYYY')}`)
                        return
                    }
                    this.handleItem(item)
                }
            }
        }
    },
}
</script>
