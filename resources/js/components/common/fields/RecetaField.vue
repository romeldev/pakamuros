<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <v-text-field hide-details dense outlined label="N°RECETA" v-mask="'############'" v-model="valueCmp"
                :loading="loading" :clearable="clearable" :readonly="readonly" :disabled="disabled"
                append-icon="mdi-file-search-outline" clear-icon="mdi-close-circle" @click:append="openEvent()"
                @change="$emit('change')" @keydown.enter="$emit('keydown:enter')" @click:clear="$emit('click:clear')">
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
            this.valueCmp = data.IdCuentaAtencion;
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
                        this.$toast2('warning', 'La receta no se encuentra vigente')
                        return
                    }
                    this.handleItem(item)
                }
            }
        }
    },
}
</script>
