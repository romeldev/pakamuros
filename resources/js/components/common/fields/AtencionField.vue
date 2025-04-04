<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <div style="width: 220px;">
                <v-text-field hide-details="auto" dense outlined label="N° Cuenta" v-mask="'############'" rounded
                    v-model="valueCmp" :readonly="readonly" :disabled="disabled || disabledSearchedCmp" :loading="loading"
                    :error-messages="errorMessages" @change="$emit('change')" @keydown.enter="$emit('keydown:enter')">
                    <template v-slot:append>
                        <v-btn v-if="isNull(value)" :disabled="disabled || disabledSearchedCmp || readonly" icon small
                            @click="openEvent()">
                            <v-icon>
                                mdi-account-search-outline
                            </v-icon>
                        </v-btn>
                        <v-btn v-if="clearable && isNotNull(value)" :disabled="disabled || readonly" icon small
                            color="primary" @click="clear()">
                            <v-icon>
                                mdi-close
                            </v-icon>
                        </v-btn>
                    </template>
                </v-text-field>
            </div>
        </template>
        <SearchAtencionV2 @click:close="closeEvent" @selected="handleItem" :apiUrl="apiUrl" returnObject
            :disableSelectFunction="disableSelectFunction">
        </SearchAtencionV2>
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
        disabledSearched: { type: Boolean, default: false },
        disableSelectFunction: { default: null },
        loading: { type: Boolean, default: false },
        error: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        enterEvent: { type: Function },
        apiUrl: { type: String, default: "/common" },
        service: { type: String, default: "getAtencionesV2" },
    },
    data: () => ({
        show: false,
        searching: false,
        searched: false,
    }),
    computed: {
        disabledSearchedCmp() {
            return this.disabledSearched && this.searched && this.isNotNull(this.value)
        },
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
    watch: {
        valueCmp(val, oldVal) {
            if (val != oldVal) {
                this.searched = false;
            }
        }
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
            // this.$emit('change')
            this.$nextTick(() => {
                this.searched = true;
            })
            this.show = false;
        },
        async search() {
            if (this.searched || !this.valueCmp) return;
            try {
                this.searching = true;
                let params = { service: this.service };
                params.IdCuentaAtencion = this.valueCmp;
                let { data } = await axios.get(this.apiUrl, { params: params });
                this.searched = true;
                if (data.data.length > 0) {
                    this.handleItem(data.data[0])
                } else {
                    this.$toast2('warning', 'Atención no encontrada')
                    this.valueCmp = null
                }
            } catch (error) {
                console.error(error)
                this.$toast2('error', 'Error al buscar atención')
            } finally {
                this.searching = false;
            }
        },
        clear() {
            this.valueCmp = null
            this.$emit('click:clear')
            this.searched = false;
        }
    },
}
</script>
