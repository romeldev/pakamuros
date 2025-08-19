<template>
    <v-dialog v-model="dialog" scrollable persistent max-width="65rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="form.busy">
            <v-card-title class="mt-n4 mb-n3">
                <v-icon left> {{ icon }} </v-icon> {{ title }} &nbsp; &nbsp;
                <AtencionField ref="atencionFieldRef" :clearable="!readonly" disabledSearched v-model="form.IdCuentaAtencion"
                    @handleItem="(item) => loadByCuenta(item.IdAtencion)" :readonly="readonly || !isCreate"
                    :disableSelectFunction="(x) => x.IdEstadoCuenta == 9" :loading="form.busy"
                    :error="form.errors.has('IdCuentaAtencion')" :error-messages="form.errors.get('IdCuentaAtencion')"
                    @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                </AtencionField>
                <v-switch class="ml-4 fix-switch" v-model="form.Seguimiento.EsControl" inset dense :readonly="readonly"
                    :label="form.Seguimiento.EsControl ? 'CONTROL' : 'CAPTACIÓN'">
                </v-switch>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()" :disabled="form.busy" title="Cerrar"
                    absolute right style="right: 20px;top: 16px;">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <FiliacionSeguimiento @success="saved" :data="form.Seguimiento" :idCuenta="form.IdCuentaAtencion"
                    :readonly="readonly" ref="seguimientoRef" />
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapActions, mapState } from "vuex";
import moment from 'moment';
import FiliacionIngreso from "./components/FiliacionIngreso.vue";
import FiliacionSeguimiento from "./components/FiliacionSeguimiento.vue";
import Captacion from "./components/Captacion.vue";
import Laboratorio from "./components/Laboratorio.vue";
import Comorbilidad from "./components/Comorbilidad.vue";
import Complicacion from "./components/Complicacion.vue";
import Tratamiento from "./components/Tratamiento.vue";
import DatosAdicionales from "./components/DatosAdicionales.vue";
export default {
    components: {
        FiliacionIngreso,
        FiliacionSeguimiento,
        Captacion,
        Laboratorio,
        Comorbilidad,
        Complicacion,
        Tratamiento,
        DatosAdicionales,
    },
    data: () => ({
        title: "FORMULARIO DIABETES",
        dialog: false,
        action: "create",
        apiUrl: "/epidemio/diabetes",
        meta: [],
        metaLoaded: false,
        tab: 'tab-1',
        dataOriginal: null,
        form: new Form({
            IdCuentaAtencion: null,
            Seguimiento: {
                EsControl: true,
                IdSeguimiento: null,
                IdPaciente: null,
                EESS: null,
                NroHistoriaClinica: null,
                NroFicha: null,
                ApellidosNombres: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                IdSexo: null,
                IdPais: null,
                IdDepartamento: null,
                IdProvincia: null,
                IdDistrito: null,
                FechaNacimiento: null,
                Edad: null,
                IdGradoInstruccion: null,
                IdDocIdentidad: null,
                NroDocumento: null,
                UbigeoRes: null,
                Direccion: null,
                Telefono: null,
                TelefonoAcompanante: null,
                Asegurado: 2,
                IdTipoSeguro: null,
                OtroSeguro: null,
            },
        }),
    }),
    computed: {
        ...mapState({
            eess: state => state.epidemio.diabetes.meta.EESS,
        }),
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        changed() {
            return JSON.stringify(this.form.data()) !== this.dataOriginal;
        },
    },
    created() {
    },
    methods: {
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacenOrigen = this.idFarmNSFDefault;
        },
        saved() {
            this.dataOriginal = JSON.stringify(this.form.data());
        },
        async openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            this.form.Seguimiento.EESS = this.eess;
            if (!data) return;
            this.form.fillMatch(data);
            await this.find(data.IdSeguimiento);
        },
        async find(id) {
            try {
                this.form.busy = true;
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
                await this.$nextTick()
                this.$refs.seguimientoRef.getProvincias();
                this.$refs.seguimientoRef.getDistritos();
                this.dataOriginal = JSON.stringify(this.form.data());
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async loadByCuenta(IdAtencion) {
            await this.$nextTick();
            try {
                this.form.busy = true;
                let { data } = await axios.get(`/epidemio/diabetes/${IdAtencion}/atencion`);
                this.handleAtencion(data);
            } catch (error) {
                this.$toast2('error', error);
                if (error.response && error.response.status === 422) {
                    this.form.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.form.busy = false;
            }
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuentaAtencion) || this.$refs.atencionFieldRef.searched) return;
            this.clearCuenta();
            this.form.busy = true;
            await this.$refs.atencionFieldRef.search()
            this.form.busy = false;
        },
        clearCuenta() {
            this.form.atencion = new Object();
            this.form.diagnosticos = new Array();
        },
        async handleAtencion(data) {
            this.form.IdCuentaAtencion = data.IdCuenta;
            this.form.Seguimiento.IdPaciente = data.Paciente.IdPaciente;
            this.form.Seguimiento.NroHistoriaClinica = data.Paciente.NroHistoriaClinica;
            this.form.Seguimiento.ApellidoPaterno = data.Paciente.ApellidoPaterno;
            this.form.Seguimiento.ApellidoMaterno = data.Paciente.ApellidoMaterno;
            this.form.Seguimiento.Nombres = data.Paciente.Nombres;
            this.form.Seguimiento.ApellidosNombres = data.Paciente.ApellidosNombres;
            this.form.Seguimiento.Sexo = data.Paciente.Sexo;
            this.form.Seguimiento.IdSexo = data.Paciente.IdTipoSexo;
            this.form.Seguimiento.IdPais = data.Paciente.IdPaisDomicilio;
            this.form.Seguimiento.IdDepartamento = data.Paciente.IdDepartamentoDomicilio;
            this.form.Seguimiento.IdProvincia = data.Paciente.IdProvinciaDomicilio;
            this.form.Seguimiento.IdDistrito = data.Paciente.IdDistritoDomicilio;
            this.form.Seguimiento.Direccion = data.Paciente.DireccionDomicilio;
            this.form.Seguimiento.FechaNacimiento = data.Paciente.FechaNacimiento;
            this.form.Seguimiento.Edad = data.Paciente.Edad;
            this.form.Seguimiento.IdGradoInstruccion = data.Paciente.IdGradoInstruccion;
            this.form.Seguimiento.IdDocIdentidad = data.Paciente.IdDocIdentidad;
            this.form.Seguimiento.NroDocumento = data.Paciente.NroDocumento;
            this.form.Seguimiento.Telefono = data.Paciente.Telefono;
            this.form.Seguimiento.TieneSeguro = data.Paciente.TieneSeguro ? 1 : 2;
            await this.$nextTick()
            this.$refs.seguimientoRef.getProvincias();
            this.$refs.seguimientoRef.getDistritos();
        },
    },
}
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
}

.fix-switch>>>label {
    margin-bottom: 0px !important;
}
</style>
