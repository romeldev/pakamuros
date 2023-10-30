<template>
    <SearchPacienteMenu @selected="handlePaciente($event)" ref="pacienteMenu">
        <template v-slot:activator>
            <v-text-field label="# HC" v-mask="'############'" v-model="valueCmp" hide-details dense outlined
                :clearable="clearable" append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                @keydown.enter="$emit('keydown:enter')" @click:append="$refs.pacienteMenu.openEvent()"
                @click:clear="clearPaciente" @change="$emit('change')">
            </v-text-field>
        </template>
    </SearchPacienteMenu>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: {
            type: [String, Number],
        },
        clearable: {
            type: Boolean,
            default: false,
        },
    },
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
        handlePaciente(paciente) {
            this.valueCmp = paciente.NroHistoriaClinica;
        },
        clearPaciente() {
            this.valueCmp = null;
        },
    },
}
</script>
