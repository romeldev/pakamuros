<template>
    <div>
        <v-data-table dense density="compact" 
            :headers="headers" 
            :items="items"  
            v-if="action=='create'"
                            >
            <template v-slot:item="{ item }">
                <tr :class="mostrarMensaje(item) == '' ?? 'fila-invalida'">
                    <td>
                        <input type="checkbox" v-if="mostrarMensaje(item) == '' ??  'disabled' " v-model="item.isSelected">
                        <v-tooltip v-if="mostrarMensaje(item) != '' " top >
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn icon v-bind="attrs" v-on="on" style="margin-left:-10px">
                                <v-icon>mdi-alert </v-icon>
                                </v-btn>
                            </template>
                            <span>{{mostrarMensaje(item)}}</span>
                        </v-tooltip>
                    </td>
                    <td>{{ item.NroArchivo }}</td>
                    <td class="text-truncate">
                        {{ item.PacienteNombre }}
                    </td>
                    <td>{{ item.FormaPago?.Descripcion ?? ''}}</td>
                    <td class="text-truncate">
                        {{ item.FechaSolicitud ? $moment(item.FechaSolicitud,"DD-MM-YYYY HH:mm").format('DD/MM/YYYY HH:mm') : ''}}
                    </td>
                    <td class="text-truncate">
                        {{ $moment(item.FechaCita,"DD-MM-YYYY HH:mm").format('DD/MM/YYYY HH:mm') }}
                    </td>
                    <td :class="item.UltimoMovimiento ? 'text-truncate': 'text-truncate text-info'" class="text-truncate">
                        {{ item.UltimoMovimiento?.destino?.Nombre ?? 'ARCHIVO CLINICO' }}
                    </td>
                    <td class="text-truncate">
                        {{ item.Servicio.Nombre }}
                    </td>
                    <td>
                        <v-text-field clearable hide-details="auto" dense
                            v-model="item.ObservacionItem"
                        ></v-text-field>
                    </td>
                </tr>
            </template>
        </v-data-table>

        <!-- tabla para editar y eliminar-->
        <v-data-table dense class="mt-4" 
            :headers="headers" 
            :items="items"
            no-data-text="No hay resultados disponibles"
            v-if="action != 'create' "
        >
            <template v-slot:item="{ item }">
                <tr>
                    <td></td>
                    <td>{{ item.Paciente.NroHistoriaClinica }}</td>
                    <td class="text-truncate">
                    {{ item.PacienteNombre }}
                    </td>
                    <td>{{ item.Atencion?.forma_pago?.Descripcion ?? '' }}</td>
                    <td class="text-truncate">{{item.FechaCita}}</td>
                    <td class="text-truncate"> {{ item.FechaSolicitud }}</td>
                    <td class="text-truncate">{{ item.Origen.Nombre}}</td>
                    <td class="text-truncate">{{ item.Destino.Nombre }}</td>
                    <td >{{ item.Observacion  }}</td>
                </tr>
            </template>
        </v-data-table>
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
                { text: 'Nro Archivo'},
                { text: 'Apellidos y Nombre'},
                { text: 'Forma Pago'},
                { text: 'Fecha. Solicitud'},
                { text: 'Fecha Requerida' },
                { text: 'Servicio Origen'},
                { text: 'Servicio Destino'},
                { text: 'Observaciones'},
            ],
        }
    },

    mounted(){

    },

    computed:{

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
