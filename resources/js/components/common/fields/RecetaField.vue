<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <v-text-field hide-details="auto" dense outlined label="N°RECETA" v-mask="'############'" v-model="valueCmp"
                :loading="loading" :background-color="backgroundColor" :readonly="readonly" :error-messages="errorMessages"
                :disabled="disabled || disabledSearchedCmp" @change="$emit('change')"
                @keydown.enter="$emit('keydown:enter')">
                <template v-slot:append>
                    <v-btn v-if="clearable && isNotNull(value)" :disabled="disabled" icon small color="primary"
                        @click="clear()">
                        <v-icon>
                            mdi-close
                        </v-icon>
                    </v-btn>
                    <v-btn :disabled="disabled || disabledSearchedCmp" icon small @click="openEvent()">
                        <v-icon>
                            mdi-file-search-outline
                        </v-icon>
                    </v-btn>
                </template>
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
        disabledSearched: { type: Boolean, default: false },
        onlyVigente: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        loading: { type: Boolean, default: false },
        enterEvent: { type: Function },
        backgroundColor: { type: String, default: null },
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
        handleItem(data, enter = false) {
            this.valueCmp = data.IdReceta;
            this.$emit('handleItem', data)
            this.$nextTick(() => {
                this.searched = true;
            })
            this.show = false;
        },
        async search() {
            if (this.searched || this.searched) return;
            if (this.valueCmp) {
                try {
                    this.searching = true;
                    let { data } = await axios.get('/common', {
                        params: {
                            service: 'getRecetaFarm',
                            IdReceta: this.valueCmp,
                        }
                    });
                    this.searched = true;
                    if (data.data.length > 0) {
                        let item = data.data[0]
                        if (this.onlyVigente && !item.Vigente) {
                            this.$toast2('warning', `Esta receta tiene fecha de vigencia ${this.$moment(item.FechaVigencia, 'YYYY-MM-DD HH:mm').format('DD-MM-YYYY')}`)
                            return
                        }
                        this.handleItem(item, true)
                    } else {
                        this.$toast2('warning', 'Receta no encontrada')
                    }
                } catch (error) {
                    console.error(error)
                    this.$toast2('error', 'Error al buscar receta')
                } finally {
                    this.searching = false;
                }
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
