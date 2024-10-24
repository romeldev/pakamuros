<template>
    <v-card outlined class="ma-3">
        <v-card-title>
            <v-icon class="mr-1">mdi-alert-octagon</v-icon>CORRIGE IDSIASIS NO ENCONTRADO
        </v-card-title>
        <v-divider class="ma-0 mb-4"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="auto">
                    <SearchNroCuenta :error="form.errors.has('nro_cuenta')" :disabled="readonly_edit"
                        :errorMessages="form.errors.get('nro_cuenta')" ref="nroCuentaRef" @selected="handleAtencion"
                        @cleared="cleared"></SearchNroCuenta>
                </v-col>
                <v-col cols="auto">
                    <template v-if="form.IdCuentaAtencion">
                        <v-card>
                            <v-card-text>
                                <v-alert border="left" colored-border color="primary">
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    Paciente:
                                                </td>
                                                <td>
                                                    {{ form.ApellidosNombres }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    {{ form.tipoDocIdentidad }}:
                                                </td>
                                                <td>
                                                    {{ form.NroDocumento }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    H.C.:
                                                </td>
                                                <td>
                                                    {{ form.NroHistoriaClinica }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    N°Cuenta:
                                                </td>
                                                <td>
                                                    {{ form.IdCuentaAtencion }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Edad:
                                                </td>
                                                <td>
                                                    {{ form.Edad }} {{ form.TipoEdad }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    F.Nacimiento:
                                                </td>
                                                <td>
                                                    {{ form.FechaNacimientoText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Servicio:
                                                </td>
                                                <td>
                                                    {{ form.servicioIngresoText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Tipo Servicio:
                                                </td>
                                                <td>
                                                    {{ form.TipoServicioText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Medico:
                                                </td>
                                                <td>
                                                    {{ form.medicoText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Estado Cuenta:
                                                </td>
                                                <td>
                                                    {{ form.estadoCuentaText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Fuente Fin.:
                                                </td>
                                                <td>
                                                    {{ form.fuenteFinanciamientoText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    IdSiaSis:
                                                </td>
                                                <td>
                                                    {{ form.IdSiaSis }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </v-alert>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn @click="fixIdSiaSis" :loading="loading_fix_idsiasis" color="primary" outlined>
                                    <v-icon>mdi-wrench-cog-outline</v-icon>
                                    Corregir IdSiaSis
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </template>
                    <template v-else>
                        <v-alert border="left" colored-border type="warning">
                            INGRESE NUMERO DE CUENTA Y PRESIONE ENTER PARA REALIZAR LA BUSQUEDA
                        </v-alert>
                    </template>
                </v-col>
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
    }),
    computed: {
        formHashMap() {
            //convert form to hashmap
            return Object.fromEntries(Object.entries(this.form.data()).map(([key, value]) => [key, value]));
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
