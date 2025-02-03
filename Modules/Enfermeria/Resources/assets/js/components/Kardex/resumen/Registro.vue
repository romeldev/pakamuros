<template>

    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="100">Cuenta</th>
                        <td>
                            {{ registro.Atencion.IdCuentaAtencion }}
                            <v-chip class="ml-3" x-small dark :color="registro.Atencion.EstadoCuentaColor">{{
                                registro.Atencion.EstadoCuenta }}</v-chip>
                        </td>
                    </tr>

                    <tr>
                        <th>Financiamiento</th>
                        <td>
                            {{ registro.FuenteFinanciamiento }}
                            <span v-if="registro.IdFuenteFinanciamiento == 3"
                                v-html="registro.CodigoAsegurado"></span>
                        </td>
                    </tr>
                    <tr>
                        <th>Servicio</th>
                        <td>
                            {{ registro.Servicio }}
                        </td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ registro.Atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                    </tr>
                    <tr>
                        <th>Médico</th>
                        <td>{{ registro.Atencion.MedicoIngreso }}</td>
                    </tr>
                    <tr>
                        <th>Cond.Estab</th>
                        <td>{{ condiciones.find(x => x.value == registro.Atencion.IdTipoCondicionAlEstab)?.text }}</td>
                    </tr>
                    <tr>
                        <th>Cond.Servicio</th>
                        <td>{{ condiciones.find(x => x.value == registro.Atencion.IdTipoCondicionAlServicio)?.text }}
                        </td>
                    </tr>
                    <tr>
                        <th>Cama</th>
                        <td>{{ registro.Estancia.Cama }}</td>
                    </tr>
                    <tr>
                        <th>Piso</th>
                        <td>{{ registro.Piso }}</td>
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
        title: 'INFORMACIÓN - REGISTRO',
    }),
    computed: {
        ...mapState({
            registro: state => state.enfermeria.kardex.form || {},
            condiciones: state => state.repo.maestras.tiposCondicionPaciente,
        })
    },
    mounted() {
        // console.log('Registro', this.registro);
    },

}
</script>

<style></style>
