<template>
    <v-card outlined v-if="atencion.IdAtencion">
        <v-card-subtitle class="py-2 d-flex">
            <span class="info--text text-h5 font-weight-bold">{{ atencion.ServicioIngreso }}</span>
            <v-spacer></v-spacer>

            <v-btn small rounded depressed color="error" outlined
                @click="$emit('click:clear')"
                v-if="action=='create'"
            >
                <v-icon color="error">mdi-broom</v-icon>
                Limpiar
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    N° Cuenta: {{ atencion.IdCuenta }} <br>
                    Fecha Ingreso: {{ $moment(atencion.FechaIngreso).format('DD/MM/YYYY') }} <br>
                    Financiamiento: {{ atencion.FuenteFinanciamiento }} <br>

                    <span v-if="atencion.GeneraPago===true">
                        Orden de pago: {{ atencion.OrdenPago.IdOrdenPago }}
                        <v-chip x-small dark
                            class="ml-3"
                            v-if="atencion.OrdenPago?.EstadoFacturacion"
                            :color="atencion.OrdenPago.EstadoFacturacion.Color"
                        >{{ atencion.OrdenPago.EstadoFacturacion.Descripcion }} (S/.{{ parseFloat(atencion.OrdenPago.OrdenPagoTotal).toFixed(2) }})</v-chip>
                    </span>
                </v-col>
            </v-row>
            <!-- {{ atencionTxt }} -->
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => {} },
        action: { type: String }
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'SERVICIO',
        }
    },

    computed: {
        atencionTxt() {
            if( this.atencion!=null && Object.keys(this.atencion).length > 0){
                const parts = [
                    'F.Ingr: '+this.$moment(this.atencion.FechaIngreso).format('DD/MM/YYYY'),
                    // this.atencion.TipoServicio,
                    `(${this.atencion.IdCuenta}: ${this.atencion.EstadoCuenta})`,
                    this.atencion.ServicioIngreso,
                    `IFFA: ${this.atencion.TipoFinanciamiento}`,
                ]

                return parts.join(' - ')
            }
            return 'ATENCION';
        },
    }
}
</script>

<style>

</style>
