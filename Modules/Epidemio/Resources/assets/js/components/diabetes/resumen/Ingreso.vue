<template>

    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" style="background-color: #115884; color: white !important;" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="130">N° Cuenta</th>
                        <td>
                            {{ registro.Atencion.IdCuentaAtencion }}
                            <v-chip class="ml-3" x-small dark :color="registro.Atencion.EstadoCuentaColor">{{
                                registro.Atencion.EstadoCuenta }}</v-chip>
                        </td>
                    </tr>

                    <tr>
                        <th>F. Financiamiento</th>
                        <td>
                            {{ registro.Atencion.FuenteFinanciamiento }}
                            <span v-if="registro.Atencion.IdFuenteFinanciamiento == 3"
                                v-html="registro.Atencion.CodigoAsegurado"></span>
                        </td>
                    </tr>
                    <tr>
                        <th>Consultorio</th>
                        <td>
                            {{ registro.Atencion.ServicioIngreso }}
                        </td>
                    </tr>
                    <tr>
                        <th>Fecha Ingreso</th>
                        <td>{{ registro.Atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                    </tr>
                    <tr>
                        <th>P. de la Salud</th>
                        <td>{{ registro.Atencion.MedicoIngreso }}</td>
                    </tr>
                    <tr>
                        <th>Cond. Estab</th>
                        <td>{{ condiciones.find(x => x.value == registro.Atencion.IdTipoCondicionAlEstab)?.text }}</td>
                    </tr>
                    <tr>
                        <th>Cond. Servicio</th>
                        <td>{{ condiciones.find(x => x.value == registro.Atencion.IdTipoCondicionAlServicio)?.text }}
                        </td>
                    </tr>

                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    data: () => ({
        title: 'I.- INFORMACIÓN - INGRESO',
    }),
    computed: {
        ...mapState({
            registro: state => state.epidemio.diabetes.form || {},
            condiciones: state => state.repo.maestras.tiposCondicionPaciente,
        })
    },
    mounted() {
    },

}
</script>

<style scoped>
.theme--light.v-data-table .v-data-table__wrapper th {
    background: #fff; /* Color de  124A71 fondo oscuro */
    color: rgb(15, 14, 14) !important;
}

/* Estilo para el cuerpo de la tabla (por defecto) */
.custom-table tbody td {
    background: #ffffff; /* Fondo de las celdas del cuerpo */
    color: #333333; /* Color del texto de las celdas */
}

/* Opcional: fondo alternativo para filas pares e impares */
.custom-table tbody tr:nth-child(even) {
    background: #f9f9f9; /* Fondo alternativo para las filas pares */
}

.custom-table tbody tr:nth-child(odd) {
    background: #ffffff; /* Fondo alternativo para las filas impares */
}
</style>
