<template>
    <v-dialog v-model="dialog" scrollable persistent max-width="90rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="form.busy">
            <v-card-title>
                <span class="headline">
                    <v-icon left> {{ icon }} </v-icon> {{ title }}
                </span>
                <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuentaAtencion"
                    @handleItem="(item) => loadByCuenta(item.IdAtencion)" :readonly="readonly || !isCreate"
                    :disableSelectFunction="(x) => x.IdEstadoCuenta != 1" :loading="form.busy"
                    :error="form.errors.has('IdCuentaAtencion')" :error-messages="form.errors.get('IdCuentaAtencion')"
                    @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                </AtencionField>
                <v-switch class="ml-4 fix-switch" v-model="form.Seguimiento.EsControl" inset
                    :label="form.Seguimiento.EsControl ? 'CONTROL' : 'CAPTACIÓN'">
                </v-switch>
                <v-spacer></v-spacer>
                <v-btn elevation="0" x-small @click="closeForm()" :disabled="form.busy" color="error" title="Cerrar" fab
                    absolute right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <hr class="my-0" />
            <v-card-text>
                <v-row dense>
                    <v-col cols="12">
                        <v-tabs centered v-model="tab" next-icon="mdi-arrow-right-bold-box-outline"
                            prev-icon="mdi-arrow-left-bold-box-outline" show-arrows>
                            <v-tab href="#tab-1" :disabled="form.busy || changed">
                                <v-icon :color="getTabColor(form.Seguimiento.IdSeguimiento)">
                                    {{ getTabIcon(form.Seguimiento.IdSeguimiento) }}</v-icon>
                                I.-RESUMEN
                            </v-tab>
                            <v-tab href="#tab-2" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.Captacion.IdCaptacion)">
                                    {{ getTabIcon(form.Captacion.IdCaptacion) }}
                                </v-icon>
                                {{ form.Seguimiento.EsControl ? 'II.-CONTROL' : 'II.-CAPTACIÓN' }}
                            </v-tab>
                            <v-tab href="#tab-3" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.Laboratorio.IdLab)">
                                    {{ getTabIcon(form.Laboratorio.IdLab) }}
                                </v-icon>
                                III.-LABORATORIO
                            </v-tab>
                            <v-tab href="#tab-4" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.Comorbilidad.IdComorbilidad)">
                                    {{ getTabIcon(form.Comorbilidad.IdComorbilidad) }}
                                </v-icon>
                                IV.-COMORBILIDADES
                            </v-tab>
                            <v-tab href="#tab-5" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.Complicacion.IdComplicacion)">
                                    {{ getTabIcon(form.Complicacion.IdComplicacion) }}
                                </v-icon>
                                V.-COMPLICACIONES
                            </v-tab>
                            <v-tab href="#tab-6" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.Tratamiento.IdTratamiento)">
                                    {{ getTabIcon(form.Tratamiento.IdTratamiento) }}
                                </v-icon>
                                VI.-TRATAMIENTO
                            </v-tab>
                            <v-tab href="#tab-7" :disabled="disableTab">
                                <v-icon :color="getTabColor(form.DatosAdicionales.IdAdicional)">
                                    {{ getTabIcon(form.DatosAdicionales.IdAdicional) }}
                                </v-icon>
                                VII.-DATOS ADICIONALES
                            </v-tab>
                        </v-tabs>
                        <v-tabs-items v-model="tab">
                            <v-tab-item value="tab-1">
                                <FiliacionSeguimiento @success="saved" :data="form.Seguimiento"
                                    :idCuenta="form.IdCuentaAtencion" :readonly="readonly" ref="seguimientoRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-2">
                                <Captacion @success="saved" :data="form.Captacion" :idCuenta="form.IdCuentaAtencion"
                                    :control="form.Seguimiento.EsControl" :readonly="readonly" ref="captacionRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-3">
                                <Laboratorio @success="saved" :data="form.Laboratorio" :idCuenta="form.IdCuentaAtencion"
                                    :control="form.Seguimiento.EsControl" :readonly="readonly" ref="LaboratorioRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-4">
                                <Comorbilidad @success="saved" :data="form.Comorbilidad"
                                    :idCuenta="form.IdCuentaAtencion" :control="form.Seguimiento.EsControl"
                                    :readonly="readonly" ref="comorbilidadRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-5">
                                <Complicacion @success="saved" :data="form.Complicacion"
                                    :idCuenta="form.IdCuentaAtencion" :control="form.Seguimiento.EsControl"
                                    :readonly="readonly" ref="complicacionRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-6">
                                <Tratamiento @success="saved" :data="form.Tratamiento" :idCuenta="form.IdCuentaAtencion"
                                    :control="form.Seguimiento.EsControl" :readonly="readonly" ref="tratamientoRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-7">
                                <DatosAdicionales @success="saved" :data="form.DatosAdicionales"
                                    :idCuenta="form.IdCuentaAtencion" :control="form.Seguimiento.EsControl"
                                    :readonly="readonly" ref="adicionalRef" />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                    <v-col cols="12">
                        <small>*Campos requeridos</small>
                    </v-col>
                </v-row>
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
            Captacion: {
                IdCaptacion: null,
                FechaCaptacion: moment().startOf('month').format('YYYY-MM-DD'),
                IdTipoCaso: null,
                TiempoEnfAnios: null,
                TiempoEnfMeses: null,
                IdTipoDiabetes: null,
                OtroTipoDiabetes: null,
                Peso: null,
                Talla: null,
                IMC: null,
                PerimetroCintura: null,
                Presion: null,
                NroConsultas: null,
                NroHospi: null,
            },
            Laboratorio: {
                IdLab: null,
                Glicemia: null,
                GlicemiaPostPrandial: null,
                TTG: null,
                HemoGlicolisada: null,
                Microalbuminuria: null,
                Proteinuria: null,
                ColesterolLDL: null,
                ColesterolHDL: null,
                ColesterolTotal: null,
                Trigliceridos: null,
                CreatininaSerica: null,
                IdEstadoCaso: null,
            },
            Comorbilidad: {
                IdComorbilidad: null,
                HipertensionArt: 0,
                Obesidad: null,
                Dislipidemia: null,
                Anemia: null,
                HigadoGraso: null,
                EnfTiroidea: null,
                Tuberculosis: null,
                Tabaquismo: null,
                Cancer: null,
                OtroCancer: null,
                Otros: 0,
                OtraComorbilidad: null,
            },
            Complicacion: {
                IdComplicacion: null,
                Evaluado: 2,
                Neuropatia: null,
                NoProliferativa: null,
                Proliferativa: null,
                SinAmputacion: null,
                ConAmputacion: null,
                Hipoglicemia: null,
                Nefropatia: null,
                EnfIsquemica: null,
                EnfCerebroVascular: null,
                EnfArterial: null,
            },
            Tratamiento: {
                IdTratamiento: null,
                TratamientoNoMed: false,
                Metformina: null,
                Sulfolinurea: null,
                InhibidoresDPP4: null,
                InsulinaHuman: null,
                InsulinaAnalogas: null,
                Glargina100: null,
                Glargina300: null,
                Lyspro: null,
                Glusilina: null,
                Aspart: null,
                Deglude: null,
                Glitazonas: null,
                Glifozinas: null,
                Agonistas: null,
                OtroTratamiento: null,
                TiempoAnios: null,
                TiempoMeses: null,
                Educacion: 2,
                IdCumplimiento: null,
                Medico: null,
                cmp: null,

            },
            DatosAdicionales: {
                IdAdicional: null,
                IdSeguimiento: null,
                IdMedicoTratante: null,
                CmpMedicoTratante: null,
                IdProfesionalCompleto: null,
                IdColegioProfCompleto: null,
                ColegiaturaProf: null,
                PuedeEnviar: false,
                Observaciones: null,
            }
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
        disableTab() {
            return this.form.busy || this.changed || this.isNull(this.form.Seguimiento.IdSeguimiento)
        }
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
            //captacion
            this.form.Captacion.Peso = data.Triaje.Peso;
            this.form.Captacion.Talla = data.Triaje.Talla;
            this.form.Captacion.Presion = data.Triaje.Presion;
            this.form.Captacion.IdTipoEdad = data.Triaje.IdTipoEdad;
            this.form.Captacion.IdTipoSexo = data.Triaje.IdTipoSexo;
            this.form.Captacion.Edad = data.Triaje.Edad;
            this.form.Captacion.TiempoEnfAnios = data.TiempoEnfermedad[0] ?? 0;
            this.form.Captacion.TiempoEnfMeses = data.TiempoEnfermedad[1] ?? 0;
            this.form.Captacion.NroConsultas = data.CEPorDiabetes12Meses;
            this.form.Captacion.NroHospi = data.HospPorDiabetes12Meses;
            this.form.Captacion.PerimetroCintura = data.TriajePab;
            //laboratorio
            this.form.Laboratorio.Glicemia = data.Laboratorio.Glicemia;
            this.form.Laboratorio.GlicemiaPostPrandial = data.Laboratorio.GlicemiaPostPrandial;
            this.form.Laboratorio.TTG = data.Laboratorio.TTG;
            this.form.Laboratorio.HemoGlicolisada = data.Laboratorio.HemoGlicolisada;
            this.form.Laboratorio.Microalbuminuria = data.Laboratorio.Microalbuminuria;
            this.form.Laboratorio.Proteinuria = data.Laboratorio.Proteinuria;
            this.form.Laboratorio.ColesterolLDL = data.Laboratorio.ColesterolLDL;
            this.form.Laboratorio.ColesterolHDL = data.Laboratorio.ColesterolHDL;
            this.form.Laboratorio.ColesterolTotal = data.Laboratorio.ColesterolTotal;
            this.form.Laboratorio.Trigliceridos = data.Laboratorio.Trigliceridos;
            this.form.Laboratorio.CreatininaSerica = data.Laboratorio.CreatininaSerica;
            //comorbilidad
            this.form.Comorbilidad.HipertensionArt = data.Comorbilidades.HipertensionArt;
            this.form.Comorbilidad.Obesidad = data.Comorbilidades.Obesidad;
            this.form.Comorbilidad.Dislipidemia = data.Comorbilidades.Dislipidemia;
            this.form.Comorbilidad.Anemia = data.Comorbilidades.Anemia;
            this.form.Comorbilidad.HigadoGraso = data.Comorbilidades.HigadoGraso;
            this.form.Comorbilidad.EnfTiroidea = data.Comorbilidades.EnfTiroidea;
            this.form.Comorbilidad.Tuberculosis = data.Comorbilidades.Tuberculosis;
            this.form.Comorbilidad.Tabaquismo = data.Comorbilidades.Tabaquismo;
            this.form.Comorbilidad.Cancer = data.Comorbilidades.Cancer;
            //complicaciones
            this.form.Complicacion.Neuropatia = data.Complicaciones.Neuropatia;
            this.form.Complicacion.NoProliferativa = data.Complicaciones.NoProliferativa;
            this.form.Complicacion.Proliferativa = data.Complicaciones.Proliferativa;
            this.form.Complicacion.SinAmputacion = data.Complicaciones.SinAmputacion;
            this.form.Complicacion.ConAmputacion = data.Complicaciones.ConAmputacion;
            this.form.Complicacion.Hipoglicemia = data.Complicaciones.Hipoglicemia;
            this.form.Complicacion.Nefropatia = data.Complicaciones.Nefropatia;
            this.form.Complicacion.EnfIsquemica = data.Complicaciones.EnfIsquemica;
            this.form.Complicacion.EnfCerebroVascular = data.Complicaciones.EnfCerebroVascular;
            //tratamiento
            this.form.Tratamiento.TratamientoNoMed = data.Tratamientos.TratamientoNoMed;
            this.form.Tratamiento.Metformina = data.Tratamientos.Metformina;
            this.form.Tratamiento.Sulfolinurea = data.Tratamientos.Sulfolinurea;
            this.form.Tratamiento.InhibidoresDPP4 = data.Tratamientos.InhibidoresDPP4;
            this.form.Tratamiento.InsulinaHuman = data.Tratamientos.InsulinaHuman;
            this.form.Tratamiento.InsulinaAnalogas = data.Tratamientos.InsulinaAnalogas;
            this.form.Tratamiento.Glargina100 = data.Tratamientos.Glargina100;
            this.form.Tratamiento.Glargina300 = data.Tratamientos.Glargina300;
            this.form.Tratamiento.Lyspro = data.Tratamientos.Lyspro;
            this.form.Tratamiento.Glusilina = data.Tratamientos.Glusilina;
            this.form.Tratamiento.Aspart = data.Tratamientos.Aspart;
            this.form.Tratamiento.Deglude = data.Tratamientos.Deglude;
            this.form.Tratamiento.Glitazonas = data.Tratamientos.Glitazonas;
            this.form.Tratamiento.Glifozinas = data.Tratamientos.Glifozinas;
            this.form.Tratamiento.Agonistas = data.Tratamientos.Agonistas;
            this.form.Tratamiento.OtroTratamiento = data.Tratamientos.OtroTratamiento;
            this.form.Tratamiento.TiempoAnios = data.Tratamientos.TiempoAnios ?? 0;
            this.form.Tratamiento.TiempoMeses = data.Tratamientos.TiempoMeses ?? 0;
            //datos adicionales
            this.form.DatosAdicionales.IdMedicoTratante = data.DatosAdicionales.IdMedicoTratante;
            this.form.DatosAdicionales.CmpMedicoTratante = data.DatosAdicionales.CmpMedicoTratante;
        },
        getTabIcon(value) {
            return this.isNull(value) ? 'mdi-checkbox-blank-outline' : 'mdi-checkbox-marked-outline';
        },
        getTabColor(value) {
            return this.isNull(value) ? 'error' : 'success';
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
