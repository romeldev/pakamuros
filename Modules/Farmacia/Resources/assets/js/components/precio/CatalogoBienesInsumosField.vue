<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{ }">
            <v-text-field hide-details="auto" dense outlined v-mask="'############'" v-model="valueCmp" :label="label"
                :readonly="readonly" :disabled="disabled" :loading="loading" :error-messages="errorMessages"
                @change="$emit('change')" @keydown.enter="$emit('keydown:enter')">
                <template v-slot:append>
                    <v-btn v-if="isNull(value)" :disabled="disabled || disabledSearchedCmp  || readonly" icon small @click="openEvent()">
                        <v-icon>
                            mdi-account-search-outline
                        </v-icon>
                    </v-btn>
                    <v-btn v-if="clearable && isNotNull(value)" :disabled="disabled || readonly" icon small color="primary"
                        @click="clear()">
                        <v-icon>
                            mdi-close
                        </v-icon>
                    </v-btn>
                </template>
            </v-text-field>
        </template>
        <!-- <CModalFarmInsumoC @click:close="closeEvent" @selected="handleItem" returnObject /> -->
        <SearchInsumos @click:close="closeEvent" @selected="handleItem" returnObject />
        
    </v-menu>
</template>

<script>
import SearchInsumos from './SearchInsumos.vue'

export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: [String, Number, Object] },
        label: { type: String, default: 'Código' },
        clearable: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        disabledSearched: { type: Boolean, default: false },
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
            this.valueCmp = data.Codigo;
            this.$emit('handleItem', data)
            this.$nextTick(() => {
                this.searched = true;
            })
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
                            service: 'getFarmInsumos',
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
        },
        clear() {
            this.valueCmp = null
            this.$emit('click:clear')
            this.searched = false;
        },
    },
}
</script>
