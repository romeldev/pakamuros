<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <table>
                <tr>
                    <th width="70">Fecha:</th>
                    <td>{{ Interconsulta.FechaSolicitud | moment('DD/MM/YYYY HH:mm')}}</td>
                </tr>
                <tr>
                    <th>Servicio:</th>
                    <td>{{ Interconsulta.Servicio}}</td>
                </tr>
                <tr>
                    <th>Medico:</th>
                    <td>{{ Interconsulta.MedicoSolicitante}}</td>
                </tr>
                <tr>
                    <th>Motivo:</th>
                    <td>{{ Interconsulta.MotivoInterconsulta}}</td>
                </tr>
                <tr>
                    <th>Resumen:</th>
                    <td>{{ Interconsulta.Resumen}}</td>
                </tr>
                <tr>
                    <th style="vertical-align:top;">DX:</th>
                    <td>
                        <ul style="margin-bottom: 0px;">
                            <li
                                v-for="dx in Interconsulta.Diagnosticos"
                                :key="dx.CodigoDiagnostico"
                            >
                                {{ dx.CodigoDiagnostico }} - {{ dx.Diagnostico }}
                            </li>
                        </ul>

                    </td>
                </tr>
            </table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        Interconsulta: { type: Object },
    },
    data() {
        return {
            title: 'SOLICITUD'
        }
    }
}
</script>