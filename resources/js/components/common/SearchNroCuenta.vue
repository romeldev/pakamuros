<template>
    <div class="row">
        <div class="col-12">
            <v-text-field dense outlined shaped v-model="nroCuenta" label="N° Cuenta" hide-details="auto" :error="error"
                :error-messages="errorMessages" append-icon="mdi-account-search-outline" clearable
                clear-icon="mdi-close-circle" @click:append="buscarInterfaz" @click:clear="limpiarVista"
                v-on:keyup.enter="buscarInterfaz" @change="form.isUpdated = true" :disabled="disabled">
            </v-text-field>
        </div>
        <c-modal-paciente ref="pacienteRef" :apiResource="apiPacienteResource" :metaService="metaPacienteService"
            @selected="cargarPaciente($event)"></c-modal-paciente>
        <CModalAtencion ref="atencionRef" :apiResource="apiAtencionResource" :metaService="metaAtencionService"
            @selected="cargarAtencion($event)"></CModalAtencion>
    </div>
</template>

<script>
export default {
    components: {},
    props: {
        error: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        hideFutures: { type: Boolean, default: false },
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
        // Interfaz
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
    watch: {
        nroCuenta: function (val) {
            this.$emit('input:changed', val)
        },
    },
    mounted() {
        this.inicializar();
    },
    methods: {
        limpiarInput() {
            this.nroCuenta = "";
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
            this.$emit('cleared')
        },
        setPaciente() {
            this.paciente = {};
        },
        setAtencion() {
            this.atencion = {};
        },
        cargarPaciente(data) {
            this.paciente = data;
            this.$refs.atencionRef.openModal(data);
        },
        cargarAtencion(data) {
            this.atencion = data;
            this.nroCuenta = data.IdCuentaAtencion;
            this.sendOutputs();
        },
        buscarInterfaz() {
            if (this.nroCuenta == null || this.nroCuenta.length < 1) {
                this.setPaciente();
                this.$refs.pacienteRef.openModal();
            } else {
                this.buscarCuenta();
            }
        },
        buscarCuenta() {
            this.loading = true;
            axios
                .get(this.apiResource, {
                    params: { service: this.metaService, nroCuenta: this.nroCuenta },
                })
                .then(({ data }) => {
                    this.paciente = data.paciente;
                    this.atencion = data.atencion;
                    this.sendOutputs();
                })
                .catch((error) => {
                    this.$store.dispatch("TOASTR_MESSAGE", {
                        message: error.response.data || error,
                        icon: "error",
                    });
                })
                .finally(() => {
                    this.loading = false;
                });
        },
    },
};
</script>

<style></style>
