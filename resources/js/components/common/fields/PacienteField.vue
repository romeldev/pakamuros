<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <v-text-field hide-details="auto" dense outlined v-mask="'############'" clear-icon="mdi-close-circle"
                append-icon="mdi-account-search-outline" v-model="valueCmp" :label="label" :clearable="clearable"
                :readonly="readonly" :disabled="disabled" :loading="loading" :error-messages="errorMessages"
                @click:append="openEvent()" @change="$emit('change')" @keydown.enter="$emit('keydown:enter')"
                @click:clear="$emit('click:clear')">
            </v-text-field>
        </template>
        <SearchPacienteV2 @click:close="closeEvent" @selected="handleItem" returnObject />
    </v-menu>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: [String, Number, Object] },
        label: { type: String, default: '#HC' },
        clearable: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        enterEvent: { type: Function },
    },
    data: () => ({
        show: false,
        searching: false,
        searched: false,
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
            this.valueCmp = data.NroHistoriaClinica;
            this.$emit('handleItem', data)
            // this.$emit('change')
            this.show = false;
        },
        async search() {
            if (this.searching || this.searched) return;
            if (this.valueCmp) {
                this.searching = true;
                try {
                    let { data } = await axios.get('/common', {
                        params: {
                            service: 'getPacientesV2',
                            hc: this.valueCmp,
                        }
                    });
                    this.searched = true;
                    if (data.data.length > 0) {
                        this.handleItem(data.data[0])
                    } else {
                        this.$toast2('warning', 'Paciente no encontrado')
                    }
                } catch (error) {
                    console.error(error)
                    this.$toast2('error', 'Error al buscar paciente')
                } finally {
                    this.searching = false;
                }
            }
        }
    },
}
</script>
