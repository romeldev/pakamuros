<template>
    <v-dialog v-model="dialog" scrollable persistent max-width="80rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="form.busy">
            <v-card-title>
                <span class="headline">
                    <v-icon left> {{ icon }} </v-icon> {{ title }}
                </span>
                <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuentaAtencion"
                    @handleItem="(item) => loadByCuenta(item.IdAtencion)" :readonly="readonly"
                    :disableSelectFunction="(x) => x.IdEstadoCuenta != 1" :loading="form.busy"
                    @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                </AtencionField>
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
                        <v-tabs centered v-model="tab">
                            <v-tab href="#tab-1" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                I.-RESUMEN
                            </v-tab>
                            <v-tab href="#tab-2" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                II.-CAPTACIÓN
                            </v-tab>
                            <v-tab href="#tab-3" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                III.-LABORATORIO
                            </v-tab>
                            <v-tab href="#tab-4" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                IV.-COMORBILIDADES
                            </v-tab>
                            <v-tab href="#tab-5" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                V.-COMPLICACIONES
                            </v-tab>
                            <v-tab href="#tab-6" :disabled="form.busy">
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                                VI.-TRATAMIENTO
                            </v-tab>
                        </v-tabs>
                        <v-tabs-items v-model="tab">
                            <v-tab-item value="tab-1">
                                <FiliacionPaciente :data="form.Paciente" ref="pacienteRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-2">
                                <Captacion :data="form.Captacion" ref="captacionRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-3">
                                <Laboratorio :data="form.Laboratorio" ref="LaboratorioRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-4">
                                <Comorbilidad :data="form.Comorbilidad" ref="comorbilidadRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-5">
                                <Complicacion :data="form.Complicacion" ref="complicacionRef" />
                            </v-tab-item>
                            <v-tab-item value="tab-6">
                                <Tratamiento :data="form.Tratamiento" ref="tratamientoRef" />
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
import FiliacionPaciente from "./components/FiliacionPaciente.vue";
import Captacion from "./components/Captacion.vue";
import Laboratorio from "./components/Laboratorio.vue";
import Comorbilidad from "./components/Comorbilidad.vue";
import Complicacion from "./components/Complicacion.vue";
import Tratamiento from "./components/Tratamiento.vue";
export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        Captacion,
        Laboratorio,
        Comorbilidad,
        Complicacion,
        Tratamiento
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
            Paciente: {
                EESS: null,
                NroHistoriaClinica: null,
                NroFicha: null,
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
                Celular: null,
                Asegurado: 2,
                IdTipoSeguro: null,
                OtroSeguro: null,
            },
            Captacion: {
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
                IdEstatus: null,
            },
            Comorbilidad: {
                HipertensionArt: 0,
                Obesidad: 0,
                Displidemia: 0,
                Anemia: 0,
                HigadoGraso: 0,
                EnfTiroidea: 0,
                Tuberculosis: 0,
                Tabaquismo: 0,
                Cancer: 0,
                OtroCancer: null,
                Otros: 0,
                OtraComorbilidad: null,
            },
            Complicacion: {
                Evaluado: 2,
                Neuropatia: 0,
                NoProliferativa: 0,
                Proliferativa: 0,
                SinAmputacion: 0,
                ConAmputacion: 0,
                Hipoglicemia: 0,
                Nefropatia: 0,
                EnfIsquemica: 0,
                EnfCerebroVascular: 0,
                EnfArterial: 0,
            },
            Tratamiento: {
                TratamientoNoMed: false,
                Metformina: 0,
                Sulfolinurea: 0,
                InhibidoresDPP4: 0,
                InsulinaHuman: 0,
                InsulinaAnalogas: 0,
                Glargina100: 0,
                Glargina300: 0,
                Lyspro: 0,
                Glusilina: 0,
                Aspart: 0,
                Deglude: 0,
                Glitazonas: 0,
                Glifozinas: 0,
                Agonistas: 0,
                OtroTratamiento: null,
                TiempoAnios: null,
                TiempoMeses: null,
                Educacion: 2,
                IdCumplimiento: null,
                Medico: null,
                cmp: null,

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
        async openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            this.form.Paciente.EESS = this.eess;
            if (data) {
                this.form.fillMatch(data);
                await this.find(data.MovNumero);
            } else {
                this.form.IdAlmacenOrigen = this.idFarmNSFDefault;
            }
        },
        async find(numero) {
            try {
                this.form.busy = true;
                let { data } = await this.form.get(`${this.apiUrl}/${numero}`);
                this.form.IdTipoConcepto = data.IdTipoConcepto;
                this.form.IdAlmacenOrigen = data.IdAlmacenOrigen;
                await this.getAlmacenesByConcept();
                this.form.fillMatch(data);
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
                let { data } = await axios.get(`/epidemio/atencion/diabetes/${IdAtencion}`);
                this.handleAtencion(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async submit() {
            try {
                // if (!this.validateForm()) return;
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                if (this.action === 'create') {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data);
                } else if (this.action === 'delete') {
                    let { data } = await this.form.delete(this.apiUrl + '/' + this.form.MovNumero);
                    this.$emit("event:success", data);
                }
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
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
            this.form.Paciente.IdPaciente = data.Paciente.IdPaciente;
            this.form.Paciente.NroHistoriaClinica = data.Paciente.NroHistoriaClinica;
            this.form.Paciente.ApellidoPaterno = data.Paciente.ApellidoPaterno;
            this.form.Paciente.ApellidoMaterno = data.Paciente.ApellidoMaterno;
            this.form.Paciente.Nombres = data.Paciente.Nombres;
            this.form.Paciente.ApellidosNombres = data.Paciente.ApellidosNombres;
            this.form.Paciente.Sexo = data.Paciente.Sexo;
            this.form.Paciente.IdSexo = data.Paciente.IdTipoSexo;
            this.form.Paciente.IdPais = data.Paciente.IdPaisDomicilio;
            this.form.Paciente.IdDepartamento = data.Paciente.IdDepartamentoDomicilio;
            this.form.Paciente.IdProvincia = data.Paciente.IdProvinciaDomicilio;
            this.form.Paciente.IdDistrito = data.Paciente.IdDistritoDomicilio;
            this.form.Paciente.Direccion = data.Paciente.DireccionDomicilio;
            this.form.Paciente.FechaNacimiento = data.Paciente.FechaNacimiento;
            this.form.Paciente.Edad = data.Paciente.Edad;
            this.form.Paciente.IdGradoInstruccion = data.Paciente.IdGradoInstruccion;
            this.form.Paciente.IdDocIdentidad = data.Paciente.IdDocIdentidad;
            this.form.Paciente.NroDocumento = data.Paciente.NroDocumento;
            this.form.Paciente.Telefono = data.Paciente.Telefono;
            this.form.Paciente.TieneSeguro = data.Paciente.TieneSeguro ? 1 : 2;
            await this.$nextTick()
            this.$refs.pacienteRef.getProvincias();
            this.$refs.pacienteRef.getDistritos();
            //captacion
            this.form.Captacion.Peso = data.Triaje.Peso;
            this.form.Captacion.Talla = data.Triaje.Talla;
            this.form.Captacion.Presion = data.Triaje.Presion;
            this.form.Captacion.IdTipoEdad = data.Triaje.IdTipoEdad;
            this.form.Captacion.IdTipoSexo = data.Triaje.IdTipoSexo;
            this.form.Captacion.Edad = data.Triaje.Edad;
            this.form.Captacion.TiempoEnfAnios = data.TiempoEnfermedad[0];
            this.form.Captacion.TiempoEnfMeses = data.TiempoEnfermedad[1];
            this.form.Captacion.NroConsultas = data.CEPorDiabetes12Meses;
            this.form.Captacion.NroHospi = data.HospPorDiabetes12Meses;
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
            this.form.Comorbilidad.Displidemia = data.Comorbilidades.Displidemia;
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
</style>
