<template>
    <div class="row">
        <div class="col-12">
            <v-text-field dense outlined shaped v-model="nroDocumento" label="N° Documento" hide-details="auto"
                :error="error" :error-messages="errorMessages" append-icon="mdi-account-search-outline" clearable
                clear-icon="mdi-close-circle" @click:append="buscarInterfaz" @click:clear="clear"
                v-on:keyup.enter="buscarInterfaz"></v-text-field>
        </div>
        <CModalPaciente ref="pacienteRef" :apiResource="apiPacienteResource" :metaService="metaPacienteService"
            @selected="handlePaciente($event)"></CModalPaciente>
    </div>
</template>

<script>
export default {
    components: {},
    props: {
        error: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        dialogWidth: { type: String, default: "80rem" },
        apiResource: { type: String, default: "/common" },
        metaService: { type: String, default: "getAtencionesByNroCuenta" },
        apiPacienteResource: { type: String, default: "common" },
        metaPacienteService: { type: String, default: "getPacientes" },
        apiAtencionResource: { type: String, default: "/common" },
        metaAtencionService: { type: String, default: "getAtencionesByPacienteId" },
    },
    data: () => ({
        // Interfaz
        dialog: false,
        nroDocumento: null,
        // Otros
        loading: false,
    }),
    watch: {
        nroDocumento: function (val) {
            this.$emit('input:changed', val)
        },
    },
    methods: {
        clear() {
            this.nroDocumento = null;
            this.$emit('click:clear')
        },
        handlePaciente(data) {
            this.nroDocumento = data.NroDocumento;
            this.$emit("selected", data);
        },
        buscarInterfaz() {
            if (this.nroDocumento == null || this.nroDocumento?.length < 1) {
                this.$refs.pacienteRef.openModal();
            } else {
                this.buscarPaciente();
            }
        },
        buscarPaciente() {
            console.log("buscarPaciente");
            this.loading = true;
            this.$refs.pacienteRef.openModal();
            this.$refs.pacienteRef.tipBusSelecPac = "NroDocumento";
            this.$refs.pacienteRef.paramBusPac = this.nroDocumento;
            this.$refs.pacienteRef.getRecordsByFilter();
        },
    },
};
</script>

<style></style>
