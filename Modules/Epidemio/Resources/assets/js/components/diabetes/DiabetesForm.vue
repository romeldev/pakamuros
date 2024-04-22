<template>
    <CDataForm dialogWidth="110rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
            <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.atencion.IdCuentaAtencion"
                @handleItem="handleAtencion" :readonly="readonly" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                :loading="form.busy" @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
            </AtencionField>
        </template>

        <template v-slot:body>
            <v-row dense>
                <v-col cols="12">
                    <FiliacionIngreso :atencion="form.atencion" :diagnosticos="form.atencion.Diagnosticos || []" />
                </v-col>
                <v-col cols="12" sm="6">
                    <FiliacionPaciente :data="form.atencion.Paciente || {}" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Captacion :data="form.Captacion" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Laboratorio :data="form.Laboratorio" />
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import FiliacionIngreso from "@moduleEpi/components/diabetes/components/FiliacionIngreso.vue";
import FiliacionPaciente from "@moduleEpi/components/diabetes/components/FiliacionPaciente.vue";
import Captacion from "@moduleEpi/components/diabetes/components/Captacion.vue";
import Laboratorio from "@moduleEpi/components/diabetes/components/Laboratorio.vue";
export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        Captacion,
        Laboratorio,
    },
    data: () => ({
        title: "FORMULARIO DIABETES",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/nota/salida",
        meta: [],
        metaLoaded: false,
        form: new Form({
            atencion: new Object(),
            IdSexo: null,
            EdadAnos: null,
            IdGradoInstruccion: null,
            IdTipoDocumento: null,
            NroDocumento: null,
            UbigeoRes: null,
            Direccion: null,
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
            if (this.isNull(this.form.atencion.IdCuentaAtencion) || this.$refs.atencionFieldRef.searched) return;
            this.clearCuenta();
            await this.$refs.atencionFieldRef.search()
        },
        clearCuenta() {
            this.form.atencion = new Object();
            this.form.diagnosticos = new Array();
        },
        handleAtencion(data) {
            this.form.atencion = data;
            console.log('atencion', data)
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
