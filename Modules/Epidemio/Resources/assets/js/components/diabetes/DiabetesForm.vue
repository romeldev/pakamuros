<template>
    <CDataForm dialogWidth="80rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
            <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuentaAtencion"
                @handleItem="handleAtencion" :readonly="readonly" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                :loading="form.busy" @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
            </AtencionField>
        </template>

        <template v-slot:body>
            <v-tabs centered v-model="tab">
                <v-tab href="#tab-1">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    I.-PACIENTE
                </v-tab>
                <v-tab href="#tab-2">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    II.-CAPTACIÓN
                </v-tab>
                <v-tab href="#tab-3">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    III.-LABORATORIO
                </v-tab>
                <v-tab href="#tab-4">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    IV.-COMORBILIDADES
                </v-tab>
                <v-tab href="#tab-5">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    V.-COMPLICACIONES
                </v-tab>
                <v-tab href="#tab-6">
                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                    VI.-TRATAMIENTO
                </v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-1">
                    <FiliacionPaciente :data="form.Paciente" />
                </v-tab-item>
                <v-tab-item value="tab-2">
                    <Captacion :data="form.Captacion" />
                </v-tab-item>
                <v-tab-item value="tab-3">
                    <Laboratorio :data="form.Laboratorio" />
                </v-tab-item>
                <v-tab-item value="tab-4">
                    <Comorbilidad :data="form.Comorbilidad" />
                </v-tab-item>
                <v-tab-item value="tab-5">
                    <Complicacion :data="form.Complicacion" />
                </v-tab-item>
                <v-tab-item value="tab-6">
                    <Tratamiento :data="form.Tratamiento" />
                </v-tab-item>
            </v-tabs-items>
            <!-- <v-row dense>
                <v-col cols="12">
                    <FiliacionPaciente :data="form.Paciente" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Captacion :data="form.Captacion" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Laboratorio :data="form.Laboratorio" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Comorbilidad :data="form.Comorbilidad" />
                </v-col>
            </v-row> -->
        </template>
    </CDataForm>
</template>

<script>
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
        apiUrl: "/farmacia/nota/salida",
        meta: [],
        metaLoaded: false,
        tab: 'tab-1',
        form: new Form({
            IdCuentaAtencion: null,
            Paciente: {
                EESS: null,
                NroHistoria: null,
                NroFicha: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                IdSexo: null,
                IdPais: null,
                FechaNacimiento: null,
                Edad: null,
                IdGradoInstruccion: null,
                IdTipoDocumento: null,
                NroDocumento: null,
                UbigeoRes: null,
                Direccion: null,
                Telefono: null,
                Celular: null,
                Asegurado: null,
                IdTipoSeguro: null,
                OtroSeguro: null,
            },
            Captacion: {
                FechaCap: null,
                IdTipoCaso: null,
                TiempoEnfAnios: null,
                TiempoEnfMeses: null,
                IdTipoDiabetes: null,
                OtroTipoDiabetes: null,
                Peso: null,
                Talla: null,
                IMC: null,
                PerimetroCintura: null,
                PASistolica: null,
                PADiastolica: null,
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
            Complicacion:{
                Evaluado: false,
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
                TratamientoNoMed: false,
                Metformina: null,
                Sulfolinurea: null,
                InhibidoresDPP4: null,
                InsulinaHuman: null,
                InsulinaAnalogas: null,
                Glitazonas: null,
                Glifozinas: null,
                Agonistas: null,
                Lyspro: null,
                Glusilina: null,
                Aspart: null,
                Deglude: null,
                Glargina100: null,
                Glargina300: null,
                OtroTratamiento: null,
                TiempAnios: null,
                TiempoMeses: null,
                Educacion: false,
                IdCumplimiento: null,
                Medico: null,
                cmp: null,

            }
        }),
    }),
    computed: {
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
    },
    created() {
        this.getResources();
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
            if (data) {
                this.form.fillMatch(data);
                await this.find(data.MovNumero);
            } else {
                this.form.IdAlmacenOrigen = this.idFarmNSFDefault;
            }
        },
        async getResources() {
            if (this.metaLoaded) return;
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('CRUDNotaSalida');
                this.meta = data;
                this.metaLoaded = true;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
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
            await this.$refs.atencionFieldRef.search()
        },
        clearCuenta() {
            this.form.atencion = new Object();
            this.form.diagnosticos = new Array();
        },
        handleAtencion(data) {
            console.log('atencion', data)
            this.form.Paciente = data.Paciente;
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
