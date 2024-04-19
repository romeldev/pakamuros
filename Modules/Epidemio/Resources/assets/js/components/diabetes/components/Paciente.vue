<template>

    <v-card outlined>
        <v-card-subtitle class="py-2">
            DATOS DEL PACIENTE
            <v-btn icon @click="search()"></v-btn>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <hr class="my-0">
        <v-card-text>
            <v-simple-table dense>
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
                                {{ atencion.IdCuenta }}
                                <v-chip class="ml-3" x-small dark :color="atencion.EstadoCuentaColor">{{
                                    atencion.EstadoCuenta }}</v-chip>
                            </td>
                        </tr>

                        <tr>
                            <th>Financiamiento</th>
                            <td>
                                {{ atencion.FuenteFinanciamiento }}
                                <span v-if="atencion.IdFuenteFinanciamiento == 3"
                                    v-html="atencion.CodigoAsegurado"></span>
                            </td>
                        </tr>

                        <tr>
                            <th>Servicio</th>
                            <td>{{ atencion.ServicioIngreso }}</td>
                        </tr>

                        <tr>
                            <th>Fecha</th>
                            <td>{{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                        </tr>

                        <tr>
                            <th>Médico</th>
                            <td>{{ atencion.MedicoIngreso }}</td>
                        </tr>

                        <tr>
                            <th>Diagnósticos</th>
                            <td>
                                <ul style="padding-left: 0px; margin-bottom: 0; list-style-type: none;">
                                    <li v-for="(diagnostico, key) in diagnosticos" :key="key">
                                        <b>{{ diagnostico.Codigo }}:</b> {{ diagnostico.Diagnostico }} -
                                        <i>({{ diagnostico.SubClasificacionDx }})</i>
                                    </li>
                                </ul>
                            </td>
                        </tr>

                        <tr>
                            <th>Cond.Estab</th>
                            <td>{{ condiciones.find(x => x.value ==
                                    atencion.IdTipoCondicionAlEstab)?.text }}</td>
                        </tr>
                        <tr>
                            <th>Cond.Servicio</th>
                            <td>{{ condiciones.find(x => x.value ==
                                    atencion.IdTipoCondicionAlServicio)?.text }}</td>
                        </tr>

                    </tbody>
                </template>
            </v-simple-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },
        diagnosticos: {
            type: Array,
            required: true,
        },
        condiciones: {
            type: Array,
            required: true,
        },
    },
    data: () => ({
        title: 'I.- DATOS DEL PACIENTE',
    }),
}
</script>

<style></style>
