<template>
    <v-card flat>
        <v-card-title>
            <v-icon left>mdi-archive-edit</v-icon>
            CORRIGE ID SIASIS NO ENCONTRADO
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="auto">
                    <SearchNroCuenta :error="form.errors.has('nro_cuenta')" :disabled="readonly_edit" :loading="loading"
                        :errorMessages="form.errors.get('nro_cuenta')" ref="nroCuentaRef" @selected="handleAtencion"
                        @cleared="cleared"></SearchNroCuenta>
                </v-col>
                <v-col cols="auto">
                    <v-btn dense dark color="warning"><v-icon left default>mdi-alert</v-icon>PRESIONE ENTER PARA BUSCAR</v-btn>
                    <!-- <v-card-subtitle class="alert alert-warning text-center" dense>
                        <h5 style="color: #43423d; height: 20px;">INGRESE NÚMERO DE CUENTA Y PRESIONE ENTER PARA REALIZAR LA BÚSQUEDA</h5>
                    </v-card-subtitle> -->
                </v-col>
                <template v-if="form.IdCuentaAtencion">
                    <v-col cols="12">
                        <v-data-table
                                    :headers="headers"
                                    :items="tableData"
                                    :loading="loading"
                                    disable-sort
                                    disable-filtering
                                    disable-pagination
                                    hide-default-footer
                                    class="mt-n2 elevation-2 rounded"
                                >
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" class="text-right">
                        <v-btn @click="fixIdSiaSis" :loading="loading_fix_idsiasis" color="primary">
                            <v-icon>mdi-wrench-cog-outline</v-icon>
                            Corregir Id SiaSis
                        </v-btn>
                    </v-col>
                </template>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions } from 'vuex';
export default {
    data: () => ({
        form: new Form({
            IdCuentaAtencion: null,
            ApellidosNombres: null,
            Edad: null,
            TipoEdad: null,
            FechaNacimientoText: null,
            tipoDocIdentidad: null,
            NroDocumento: null,
            NroHistoriaClinica: null,
            Sexo: null,
            medicoText: null,
            estadoCuentaText: null,
            fuenteFinanciamientoText: null,
            IdSiaSis: null,
            seguroSis: {},
            servicioIngresoText: null,
            TipoServicioText: null,
            TipoServicioAbreviatura: null,
        }),
        readonly_edit: false,
        loading_fix_idsiasis: false,
        loading: false,
        headers: [
            { text: 'Paciente', value: 'Paciente', align: 'center' },
            { text: 'Tipo Documento', value: 'tipoDocIdentidad', align: 'center' },
            { text: 'N° Documento', value: 'NroDocumento', align: 'center' },
            { text: 'N° HC', value: 'NroHistoriaClinica', align: 'center' },
            { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
            { text: 'Edad', value: 'Edad', align: 'center' },
            { text: 'F. Nacimiento', value: 'FechaNacimientoText', align: 'center' },
            { text: 'Consultorio', value: 'servicioIngresoText' },
            { text: 'Tipo Servicio', value: 'TipoServicioText', align: 'center' },
            { text: 'Médico', value: 'medicoText' },
            { text: 'Estado Cuenta', value: 'estadoCuentaText', align: 'center' },
            { text: 'F. Financ.', value: 'fuenteFinanciamientoText', align: 'center' },
            { text: 'Id SiaSis', value: 'IdSiaSis', align: 'center' },
        ],
    }),
    computed: {
        formHashMap() {
            //convert form to hashmap
            return Object.fromEntries(Object.entries(this.form.data()).map(([key, value]) => [key, value]));
        },
        tableData() {
            return [
                {
                Paciente: this.form.ApellidosNombres,
                tipoDocIdentidad: this.form.tipoDocIdentidad,
                NroDocumento: this.form.NroDocumento,
                NroHistoriaClinica: this.form.NroHistoriaClinica,
                IdCuentaAtencion: this.form.IdCuentaAtencion,
                Edad: `${this.form.Edad} ${this.form.TipoEdad}`,
                FechaNacimientoText: this.form.FechaNacimientoText,
                servicioIngresoText: this.form.servicioIngresoText,
                TipoServicioText: this.form.TipoServicioText,
                medicoText: this.form.medicoText,
                estadoCuentaText: this.form.estadoCuentaText,
                fuenteFinanciamientoText: this.form.fuenteFinanciamientoText,
                IdSiaSis: this.form.IdSiaSis,
                },
            ];
        },
    },
    methods: {
        ...mapActions({
            fetch_common: "soporte/config/FETCH_TO_COMMON"
        }),
        handleAtencion(data) {
            this.form.innerAssignForm(data.atencion);
            this.form.innerAssignForm(data.paciente);
        },
        cleared() {
            this.form.reset();
            this.form.clear();
            this.$refs.nroCuentaRef.limpiarInput();
            this.$emit("cleared");
        },
        async fixIdSiaSis() {
            try {
                this.loading_fix_idsiasis = true;
                let params = {
                    service: "fixAtencionSis",
                    params: {
                        nro_cuenta: this.form.IdCuentaAtencion,
                    }
                }
                await this.fetch_common(params)
                this.$toast('success', "IdSiaSis corregido");
                this.$refs.nroCuentaRef.buscarInterfaz();
            } finally {
                this.loading_fix_idsiasis = false;
            }
        }
    },

}
</script>

<style scoped>
.v-alert table tbody tr td:first-child {
    font-weight: bold !important;
}
</style>
