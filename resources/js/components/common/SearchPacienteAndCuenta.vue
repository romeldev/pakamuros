<template>
    <div class="row">
        <div class="col-sm-12 col-md-4">
            <v-select dense :outlined="outlined" v-model="filter.type" :items="tiposBusquedasPac" hide-details="auto" outlined
                label="TIPO FILTRO"></v-select>
        </div>
        <div class="col-sm-12 col-md-8">
            <v-text-field dense :outlined="outlined" v-model="filter.parameter" label="PACIENTE" hide-details="auto" outlined
                :error="error" :error-messages="errorMessages" append-icon="mdi-account-search-outline" clearable
                clear-icon="mdi-close-circle" @click:append="buscarInterfaz" @click:clear="limpiarVista"
                v-on:keyup.enter="buscarInterfaz" @change="form.isUpdated = true"></v-text-field>
        </div>
        <c-modal-paciente ref="pacienteRef" :apiResource="apiPacienteResource" :metaService="metaPacienteService"
            @selected="cargarPaciente($event)"></c-modal-paciente>
        <c-modal-atencion ref="atencionRef" :apiResource="apiAtencionResource" :metaService="metaAtencionService"
            validateEstate @selected="cargarAtencion($event)"></c-modal-atencion>
    </div>
</template>

<script>
export default {
    components: {},
    props: {
        error: { type: Boolean, default: false },
        outlined: { type: Boolean, default: false },
        errorMessages: { type: Array / String, default: () => Array() },
        dialogWidth: { type: String, default: "80rem" },
        apiResource: { type: String, default: "/common" },
        metaService: { type: String, default: "getAtencionesFullData" },
        apiPacienteResource: { type: String, default: "common" },
        metaPacienteService: { type: String, default: "getPacientes" },
        apiAtencionResource: { type: String, default: "/common" },
        metaAtencionService: { type: String, default: "getAtencionesByPacienteId" },
    },
    data: () => ({
        tiposBusquedasPac: [
            { value: "NroHistoriaClinica", text: "Historia Clínica" },
            { value: "NroDocumento", text: "N° Documento" },
            { value: "ApeNom", text: "Apellidos y nombres" },
            { value: "IdPaciente", text: "ID de Paciente" },
        ],
        // Interfaz
        filter: new Form({
            type: "ApeNom",
            parameter: null,
        }),
        dialog: false,
        nroCuenta: "",
        // Paciente
        paciente: {},
        // Atencion
        atencion: {},
        // Otros
        loading: false,
        form: new Form({
            atencion_id: null,
        }),
    }),
    mounted() {
        this.inicializar();
    },
    methods: {
        limpiarInput() {
            this.filter.clear();
            this.filter.reset();
        },
        inicializar() {
            this.limpiarVista();
        },
        sendOutputs() {
            this.$emit("selected", {
                atencion: this.atencion,
                paciente: this.paciente,
            });
            //this.limpiarVista();
        },
        limpiarVista() {
            this.setPaciente();
            this.setAtencion();
            this.$emit("cleared");
        },
        setPaciente() {
            this.paciente = {};
        },
        setAtencion() {
            this.atencion = {};
        },
        cargarPaciente(data) {
            this.paciente = data;
            this.$emit("onlyPaciente", { paciente: this.paciente });
            this.$refs.atencionRef.openModal(data);
        },
        cargarAtencion(data) {
            this.atencion = data;
            this.nroCuenta = data.IdAtencion;
            this.sendOutputs();
        },
        buscarInterfaz() {
            this.setPaciente();
            this.$refs.pacienteRef.openModal({ filter: this.filter });
        },
    },
};
</script>

<style></style>
