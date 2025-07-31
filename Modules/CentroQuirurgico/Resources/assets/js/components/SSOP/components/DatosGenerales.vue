<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col sm="3">
                    <AtencionField ref="nroCuentaRef" clearable disabledSearched v-model="form.IdCuenta"
                        @handleItem="handleCuenta" :readonly="action != 'create'" apiUrl="/cqx/common"
                        service="getAtencionesSSOP" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                        :loading="form.busy" :error="form.errors.has('IdCuenta')"
                        :error-messages="form.errors.get('IdCuenta')" @keydown:enter="searchCuenta()"
                        @click:clear="cleared()">
                    </AtencionField>
                </v-col>
                <v-col sm="7">
                    <v-text-field dense outlined hide-details="auto" label="Apellidos y nombres (Paciente)"
                        v-model="form.ApellidosNombres" readonly />
                </v-col>
                <v-col sm="2">
                    <v-text-field dense outlined hide-details="auto" label="N° Historia Clínica"
                        v-model="form.NroDocumento" readonly />
                </v-col>
                <!--v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" :label="form.TipoDocumento"
                        v-model="form.NroDocumento" readonly />
                </v-col-->
            
                <v-col sm="2">
                    <v-text-field dense outlined readonly hide-details="auto" label="Edad" v-model="form.EdadText"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('Edad')" />
                </v-col>

                <v-col sm="2">
                    <v-text-field dense outlined readonly hide-details="auto" label="Sexo" v-model="form.Sexo" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="Financiamiento"
                        v-model="form.FuenteFinanciamiento" />
                </v-col>

                <!--v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="N°ARCHIVO"
                        v-model="form.NroHistoriaClinica" />
                </v-col-->
                <v-col sm="2">
                    <v-text-field dense outlined readonly hide-details="auto" v-model="form.SIS" :label="form.TipoSIS"
                        :error-messages="form.errors.get('IdSiaSis')" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" type="date" label="Fecha (Cirugía)"
                        :error-messages="form.errors.get('FechaEstimadaQx')" :disabled="form.EsEmergencia"
                        v-model="form.FechaEstimadaQx" />
                </v-col>
           
                <v-col sm="7">
                    <v-radio-group v-model="form.EsEmergencia" row :error-messages="form.errors.get('EsEmergencia')"
                        class="mt-1">
                        <v-radio label="Cirugía día/Procedimiento" :value="null" class="fix_radio"></v-radio>
                        <v-radio label="Emergencia" :value="true" class="fix_radio"></v-radio>
                        <v-radio label="Electiva" :value="false" class="fix_radio"></v-radio>
                    </v-radio-group>
                </v-col>
                <v-col cols="5">
                    <v-autocomplete dense outlined hide-details="auto" label="Consultorio Origen" :readonly="readonly"
                        v-model="form.ServicioId" :items="servicios" :error-messages="form.errors.get('ServicioId')">
                    </v-autocomplete>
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
        action: { type: String, required: true },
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
    beforeDestroy() {
        //this.$refs.nroCuentaRef.limpiarInput();
    },
    methods: {
        cleared() {
            this.form.clear();
            this.form.reset();
        },
        handleCuenta(data) {
            //console.log('Datos recibidos en handleCuenta:', data);
            this.form.PacienteId = data.IdPaciente;
             this.form.idFuenteFinanciamiento = data.idFuenteFinanciamiento;
            this.form.ServicioId = data.IdServicioIngreso;
            this.form.AtencionId = data.IdAtencion;
            this.form.TipoEdadId = data.IdTipoEdad;
            this.form.Edad = data.Edad;
            this.form.EdadText = data.EdadText;
            this.form.Sexo = data.Sexo;
            this.form.FuenteFinanciamiento = data.FuenteFinanciamiento;
            this.form.IdSiaSis = data.IdSiaSis;
            this.form.Hemoglobina = data.Hemoglobina ?? {},
                this.form.GrupoSanguineo = data.GrupoSanguineo ?? {},
                this.form.FactorRH = data.FactorRH ?? {},
                //showing
                this.form.ApellidosNombres = data.ApellidosNombres;
            this.form.TipoDocumento = data.TipoDocumento;
            this.form.NroDocumento = data.NroDocumento;
            this.form.NroHistoriaClinica = data.NroHistoriaClinica;
            this.form.IdCuenta = data.IdCuenta;
            // this.form.DireccionDomicilio = data.DireccionDomicilio;
            this.form.SIS = data.SIS;
            this.form.TipoSIS = data.TipoSIS;
            this.form.IdTipoFinanciamiento = data.IdTipoFinanciamiento;
            this.$emit("fetchHistorico", data);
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
