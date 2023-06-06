<template>
    <div class="row">
        <div class="col-12">
            <v-text-field dense outlined v-model="nroCuenta" :label="labelComputed" hide-details="auto" :error="error"
                :error-messages="errorMessages" append-icon="mdi-account-search-outline" clearable
                clear-icon="mdi-close-circle" @click:append="buscarInterfaz" @click:clear="limpiarVista"
                v-on:keyup.enter="buscarInterfaz" @change="form.isUpdated = true" :disabled="disabled" class="cust-m-0">
                <template #prepend>
                    <v-btn-toggle dense mandatory v-model="form.BuscarPor" @change="changeFilter">
                        <v-btn value="Codigo">
                            <v-icon small>mdi-pound</v-icon>
                        </v-btn>

                        <v-btn value="Descripcion">
                            <v-icon small>mdi-format-text</v-icon>
                        </v-btn>
                    </v-btn-toggle>
                </template>
            </v-text-field>
        </div>
        <c-modal-paciente ref="pacienteRef" :apiResource="apiPacienteResource" :metaService="metaPacienteService"
            @selected="cargarPaciente($event)"></c-modal-paciente>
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
            BuscarPor: "Codigo",
            atencion_id: null,
        }),
    }),
    computed:{
        labelComputed(){
            return this.form.BuscarPor == 'Codigo' ? 'N° Documento' : 'Apellidos y Nombres';
        }
    },
    watch: {
        nroCuenta: function (val) {
            this.$emit('input:changed', val)
        },
    },
    mounted() {
        this.inicializar();
    },
    methods: {
        changeFilter() {
            this.search = ''
            this.items = []
        },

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
                // this.buscarCuenta();
            }
        },
    },
};
</script>
<style scoped>
.cust-m-0 >>> .v-input__prepend-outer{
    margin-top: 0 !important;
    margin-right: 0 !important;
}
</style>
