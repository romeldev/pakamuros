<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>

                <v-col sm="3">
                    <SearchNroCuenta :error="form.errors.has('atencion_id')" :disabled="readonly"
                        :errorMessages="form.errors.get('atencion_id')" ref="nroCuentaRef" @selected="handleAtencion"
                        @cleared="cleared" />
                </v-col>
                <v-col sm="9">
                    <v-text-field dense outlined hide-details="auto" label="APELLIDOS Y NOMBRES (PACIENTE)"
                        v-model="paciente.ApellidosNombres" readonly />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" :label="paciente.tipoDocIdentidad"
                        v-model="paciente.NroDocumento" readonly />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="EDAD" v-model="form.edad_text"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('edad')" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="ARCHIVO CLINICO"
                        v-model="paciente.NroHistoriaClinica" />
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" v-model="paciente.seguroSis.sis"
                        :label="paciente.seguroSis.id ? paciente.seguroSis.descTipoSeguro : 'SIS'"
                        :error-messages="form.errors.get('IdSiaSis')" />
                </v-col>
                <v-col cols="3">
                    <v-autocomplete dense outlined hide-details="auto" label="Serv.Origen" :readonly="readonly"
                        v-model="form.servicio_id" :items="servicios" :error-messages="form.errors.get('servicio_id')">
                    </v-autocomplete>
                </v-col>
                <v-col sm="6">
                    <v-radio-group v-model="form.es_emergencia" row :error-messages="form.errors.get('es_emergencia')" class="mt-1">
                        <v-radio label="CIRUGIA DIA/PROCEDIMIENTO" :value="null" class="fix_radio"></v-radio>
                        <v-radio label="EMERGENCIA" :value="true" class="fix_radio"></v-radio>
                        <v-radio label="ELECTIVA" :value="false" class="fix_radio"></v-radio>
                    </v-radio-group>
                </v-col>
                <v-col sm="3">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA (CIRUGÍA)"
                        :error-messages="form.errors.get('fecha_estimada_qx')" :disabled="form.es_emergencia"
                        v-model="form.fecha_estimada_qx" />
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
        paciente: { type: Object },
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
            this.paciente.clear();
            this.paciente.reset();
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
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>
