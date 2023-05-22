<template>

    <v-row>

        <!-- INGRESO -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="py-2">
                    INGRESO
                </v-card-subtitle>
                <v-card-text>
                    <table width="100%">
                        <tr>
                            <th width="70">Atencion</th>
                            <td>{{Atencion.IdAtencion}}</td>
                            <th>Cuenta:</th>
                            <td>{{Atencion.IdCuenta}}</td>
                            <td>
                                <v-chip x-small dark
                                    v-if="Atencion.EstadoCuenta"
                                    :color="Atencion.EstadoCuenta.Color"
                                >{{Atencion.EstadoCuenta.Descripcion}}</v-chip>
                            </td>
                        </tr>
                        <tr>
                            <th>F.Financ:</th>
                            <td>{{Atencion.FuenteFinanciamiento}}</td>
                            <td colspan="3">{{Atencion.CodigoAsegurado}}</td>
                        </tr>
                    </table>

                </v-card-text>
            </v-card>
        </v-col>

        <!-- PACIENTE -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="py-2">
                    PACIENTE
                </v-card-subtitle>
                <v-card-text>
                    <table width="100%">
                        <tr>
                            <th width="70">Nombre:</th>
                            <td cols="3">{{Paciente.ApellidosNombres}}</td>
                        </tr>
                        <tr>
                            <th>Historia:</th>
                            <td>{{Paciente.NroHistoria}}</td>
                            <th>{{Paciente.DocIdentidad| 'DOC'}}:</th>
                            <td>{{Paciente.NroDocumento}}</td>
                        </tr>
                        <tr>
                            <th>Sexo:</th>
                            <td>{{Paciente.Sexo}}</td>
                            <th>Edad:</th>
                            <td>{{Paciente.Edad}}</td>
                        </tr>
                    </table>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- EVOLUCION -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="py-2">
                    EVOLUCION
                </v-card-subtitle>
                <v-card-text>
                    <table width="100%" border="0">
                        <tr>
                            <th width="70">Medico:</th>
                            <td>{{Evolucion.Medico}}</td>
                        </tr>
                        <tr>
                            <th>Fecha:</th>
                            <td>{{Evolucion.Fecha | moment('DD/MM/YYYY HH:mm')}}</td>
                        </tr>
                        <tr>
                            <th style="vertical-align:top;">Subjetivo:</th>
                            <td>{{Evolucion.Subjetivo}}</td>
                        </tr>
                        <tr>
                            <th style="vertical-align:top;">E.Fisico:</th>
                            <td>
                                {{Evolucion.EFGeneral}}
                                {{Evolucion.EFRespiratorio}}
                                {{Evolucion.EFCardiovascular}}
                                {{Evolucion.EFAbdomen}}
                                {{Evolucion.EFNeurologico}}
                                {{Evolucion.EFGenitourinario}}
                                {{Evolucion.EFLocomotor}}
                                {{Evolucion.Otros}}
                            </td>
                        </tr>
                        <tr>
                            <th style="vertical-align:top;">Apreciacion:</th>
                            <td>{{Evolucion.Apreciacion}}</td>
                        </tr>
                        <tr>
                            <th style="vertical-align:top;">Prescripcion:</th>
                            <td>
                                <ul style="margin-bottom: 0" v-if="Array.isArray(Evolucion.Prescripcion)">
                                    <li
                                        v-for="(item, key) in Evolucion.Prescripcion"
                                        :key="key"
                                    >{{ item.text }}</li>
                                </ul>
                            </td>
                        </tr>
                    </table>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- ESTANCIA -->
        <!-- <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="py-2">
                    ESTANCIA
                </v-card-subtitle>
                <v-card-text>
                    <pre>{{ Estancia }}</pre>
                </v-card-text>
            </v-card>
        </v-col> -->
    </v-row>
</template>

<script>
export default {
    props: {
        Atencion: { type: Object },
        Paciente: { type: Object },
        Evolucion: { type: Object },
        Estancia: { type: Object },
    },
    data() {
        return {
            title: 'Info General'
        }
    }
}
</script>
