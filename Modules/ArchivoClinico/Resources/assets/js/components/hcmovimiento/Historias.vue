<template>
<div>
        <v-row dense class="ma-0">
            <v-col cols="12">
                <v-text-field class="mt-4"
                label="Paciente"
                :value="pacienteNombre"
                readonly outlined
                plain dense
                hide-details
                /> 
            </v-col>
            <v-col cols="12" class="pa-2" v-if="action=='create'">
                <v-data-table dense density="compact" 
                    :headers="headers" class="elevation-2 rounded"
                    :items="items" disable-sort>
                    <template v-slot:item="{ item }">
                        <tr :class="mostrarMensaje(item) == '' ?? 'fila-invalida'">
                            <td class="text-center">
                                <input type="checkbox" v-if="mostrarMensaje(item) == '' ??  'disabled' " v-model="item.isSelected">
                                <v-tooltip v-if="mostrarMensaje(item) != '' " top >
                                    <template v-slot:activator="{ on, attrs }">
                                        <v-btn icon v-bind="attrs" v-on="on" style="margin-left:-10px">
                                        <v-icon color="warning">mdi-alert </v-icon>
                                        </v-btn>
                                    </template>
                                    <span>{{mostrarMensaje(item)}}</span>
                                </v-tooltip>
                            </td>
                            <!-- <td>{{ item.NroArchivo }}</td>
                            <td class="text-truncate">
                                {{ item.PacienteNombre }}
                            </td> -->
                            <td class="text-center">{{ item.FormaPago?.Descripcion ?? ''}}</td>
                            <td class="text-truncate text-center">
                                {{ item.FechaSolicitud ? $moment(item.FechaSolicitud,"DD-MM-YYYY HH:mm").format('DD/MM/YYYY HH:mm') : ''}}
                            </td>
                            <td class="text-truncate text-center">
                                {{ $moment(item.FechaCita,"DD-MM-YYYY HH:mm").format('DD/MM/YYYY HH:mm') }}
                            </td>
                            <td :class="item.UltimoMovimiento ? 'text-truncate': 'text-truncate text-info'" class="text-truncate text-center">
                                {{ item.UltimoMovimiento?.destino?.Nombre ?? 'ARCHIVO CLINICO' }}
                            </td>
                            <td class="text-truncate">
                                {{ item.Servicio.Nombre }}
                            </td>
                            <td class="text-center">
                                <v-text-field clearable hide-details="auto" dense
                                    v-model="item.ObservacionItem" outlined
                                ></v-text-field>
                            </td>
                        </tr>
                    </template>
                </v-data-table>
            </v-col>
            <v-col cols="12" v-if="action != 'create' " class="pa-2">
                <!-- tabla para editar y eliminar-->
                <v-data-table dense
                    :headers="headers" class="elevation-2 rounded"
                    :items="items" disable-sort
                    no-data-text="No hay resultados disponibles"
                >
                    <template v-slot:item="{ item }">
                        <tr>
                            <td></td>
                            <!-- <td>{{ item.Paciente.NroHistoriaClinica }}</td>
                            <td class="text-truncate">
                            {{ item.PacienteNombre }}
                            </td> -->
                            <td class="text-center">{{ item.Atencion?.forma_pago?.Descripcion ?? '' }}</td>
                            <td class="text-truncate text-center">{{item.FechaCita}}</td>
                            <td class="text-truncate text-center"> {{ item.FechaSolicitud }}</td>
                            <td class="text-truncate text-center">{{ item.Origen.Nombre}}</td>
                            <td class="text-truncate text-center">{{ item.Destino.Nombre }}</td>
                            <td >{{ item.Observacion  }}</td>
                        </tr>
                    </template>
                </v-data-table>
            </v-col>
        </v-row>
        </div>
</template>

<script>

export default {

    props:{
        action: { type: String, default: 'create' },
        items: { type: Array, default: []},
        form: { type: Object, default: null},
        IdServicioArchivo: { type: Number, default: null}
    },

    data() {
        return {
            empleados: null,
            empleadoId: null,
            loading: false,

            headers: [
                { text: '', value: '', align: 'center' },
                // { text: 'N° Archivo'},
                // { text: 'Apellidos y Nombre'},
                { text: 'Forma Pago', align: 'center'},
                { text: 'Fecha Solicitud', align: 'center'},
                { text: 'Fecha Requerida', align: 'center' },
                { text: 'Servicio Origen', align: 'center'},
                { text: 'Servicio Destino', align: 'center'},
                { text: 'Observaciones', align: 'center'},
            ],
        }
    },

    mounted(){

    },

    computed:{
        pacienteNombre() {
            return this.items[0]?.PacienteNombre || '';
        }
    },

    watch: {
    },


    methods: {

        mostrarMensaje(item){
            
            let message = '';
            // devolucion de archivo
            if(this.form.IdMotivo == '9'){
                item.UltimoMovimiento.IdServicioDestino == this.IdServicioArchivo  ? message = 'La Hc ya está en el Archivo' : ''
                return message;
            }
            // transferencia entre servicios no hay filtro
            if(this.form.IdMotivo == '7') return message;

            if (item.UltimoMovimiento && item.UltimoMovimiento?.IdServicioDestino != this.IdServicioArchivo ) {
                message = `La HC salió el día ${ Moment(item.UltimoMovimiento.FechaMovimiento).format("DD-MM-YYYY")} al  servicio ${item.UltimoMovimiento.destino.Nombre} `;
            }

            if (item.FormaPago) {
                if (item.FormaPago.GeneraPago == 1 && this.form.IdMotivo == '1') { // SOLO SE FILTRA PAGO SI ES POR CE
                if(item.Servicio.CostoCeroCE == 'S')return message; // si servicio no tiene costo
                if(!item.FacturacionCuentaAtencion) message += ' Falta Generar Cuenta Facturacion';
                else if (item.OrdenServicio.IdEstadoFacturacion != 4 && item.MontoPago > 0) message += ' Falta realizar pago';
                }
            }

            return message;
        }

    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
