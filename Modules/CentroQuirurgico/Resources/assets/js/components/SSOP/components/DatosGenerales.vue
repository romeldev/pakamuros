<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col sm="3">
                    <AtencionField ref="nroCuentaRef" clearable disabledSearched v-model="form.IdCuenta"
                        @handleItem="handleCuenta" :readonly="readonly" apiUrl="/cqx/common" service="getAtencionesSSOP"
                        :disableSelectFunction="(x) => x.IdEstadoCuenta != 1" :loading="form.busy"
                        :error="form.errors.has('IdCuenta')" :error-messages="form.errors.get('IdCuenta')"
                        @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                    </AtencionField>
                </v-col>
                <v-col sm="9">
                    <v-text-field dense outlined hide-details="auto" label="APELLIDOS Y NOMBRES (PACIENTE)"
                        v-model="form.ApellidosNombres" readonly />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" :label="form.TipoDocumento"
                        v-model="form.NroDocumento" readonly />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="EDAD" v-model="form.EdadText"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('Edad')" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="N°ARCHIVO"
                        v-model="form.NroHistoriaClinica" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" v-model="form.SIS"
                        :label="form.TipoSIS" :error-messages="form.errors.get('IdSiaSis')" />
                </v-col>
                <v-col cols="3">
                    <v-autocomplete dense outlined hide-details="auto" label="Serv.Origen" :readonly="readonly"
                        v-model="form.ServicioId" :items="servicios" :error-messages="form.errors.get('ServicioId')">
                    </v-autocomplete>
                </v-col>
                <v-col sm="6">
                    <v-radio-group v-model="form.EsEmergencia" row :error-messages="form.errors.get('EsEmergencia')"
                        class="mt-1">
                        <v-radio label="CIRUGIA DIA/PROCEDIMIENTO" :value="null" class="fix_radio"></v-radio>
                        <v-radio label="EMERGENCIA" :value="true" class="fix_radio"></v-radio>
                        <v-radio label="ELECTIVA" :value="false" class="fix_radio"></v-radio>
                    </v-radio-group>
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA (CIRUGÍA)"
                        :error-messages="form.errors.get('FechaEstimadaQx')" :disabled="form.EsEmergencia"
                        v-model="form.FechaEstimadaQx" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    components: {},
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),
        serv_dest() {
            if (this.servicios) {
                return this.servicios.filter(x => [2, 3, 4].includes(x.IdTipoServicio));
            }
            return [];
        },
    },
    methods: {
        cleared() {
            this.form.clear();
            this.form.reset();
        },
        handleCuenta(data) {
            console.log(data)
            this.form.ApellidosNombres = data.ApellidosNombres;
            this.form.TipoDocumento = data.TipoDocumento;
            this.form.NroDocumento = data.NroDocumento;
            this.form.DireccionDomicilio = data.DireccionDomicilio;
            this.form.NroHistoriaClinica = data.NroHistoriaClinica;
            this.form.Edad = data.Edad;
            this.form.TipoEdad = data.TipoEdad;
            //
            this.form.IdCuenta = data.IdCuenta;
            this.form.ServicioId = data.IdServicioIngreso;
            this.form.AtencionId = data.IdAtencion;
            this.form.TipoEdadId = data.IdTipoEdad;
            this.form.Edad = data.Edad;
            this.form.EdadText = data.EdadText;
            this.form.PacienteId = data.IdPaciente;
            this.form.SIS = data.SIS;
            this.form.TipoSIS = data.TipoSIS;
            this.form.IdSiaSis = data.IdSiaSis;
            this.form.IdTipoFinanciamiento = data.IdTipoFinanciamiento;
            // if (data.SeguroSis != null) {
            //     // this.paciente.seguroSis = data.SeguroSis;
            // }

        },
        handleAtencion(data) {
            let nroCuenta = data.atencion.IdCuentaAtencion;
            this.paciente.innerAssignForm(data.paciente);
            this.form.servicio_id = data.atencion.IdServicioIngreso;
            this.form.atencion_id = data.atencion.IdAtencion;
            this.form.tipo_edad_id = data.paciente.IdTipoEdad;
            this.form.edad = data.paciente.Edad;
            this.form.edad_text = this.paciente.Edad + " " + this.paciente.TipoEdad;
            this.form.paciente_id = data.paciente.IdPaciente;
            this.form.IdSiaSis = data.atencion.IdSiaSis;
            this.form.IdTipoFinanciamiento = data.atencion.IdTipoFinanciamiento;
            this.$refs.nroCuentaRef.nroCuenta = nroCuenta;
            this.$emit("fetchHistorico", data);
            // this.$refs.historialSSOP.fetchHistorico(data.atencion.IdAtencion)
            if (data.atencion.seguroSis != null) {
                this.paciente.seguroSis = data.atencion.seguroSis;
            }
        },


        ///
        handleDiagnostico(item) {
            this.form.IdDiagnostico = item.value;
            this.form.Diagnostico = item.text;
            this.$toast2("success", item.text + " agregado correctamente");
        },
        clearDiagnostico() {
            this.form.IdDiagnostico = null;
            this.form.Diagnostico = null;
        },
        handleProcedimiento(item) {
            this.form.IdProcedimiento = item.value;
            this.form.Procedimiento = item.text;
            this.$toast2("success", item.text + " agregado correctamente");
        },
        clearProcedimiento() {
            this.form.IdProcedimiento = null;
            this.form.Procedimiento = null;
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.nroCuentaRef.searched) return;
            this.clearCuenta();
            this.form.busy = true;
            await this.$refs.nroCuentaRef.search();
            this.form.busy = false;
        },
        async clearCuenta() { },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>
