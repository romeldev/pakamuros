<template>
    <v-container v-if="ordenes.length > 0">
        <v-data-table class="mt-2 rounded elevation-2"  dense :headers="headers" :items="ordenes" :loading="loading" disable-sort
            :items-per-page="5" density="compact">

            <template v-slot:[`item.FechaCreacion`]="{ item }">
                {{ $moment(item.FechaCreacion).format('DD/MM/YYYY HH:mm') }}
            </template>
            <template v-slot:[`item.FechaDespacho`]="{ item }">
                {{ $moment(item.FechaDespacho).format('DD/MM/YYYY HH:mm') }}
            </template>

            <template v-slot:[`item.Producto.Nombre`]="{ item }">
                <v-tooltip top >
                        <template v-slot:activator="{ on, attrs }">
                            <span v-bind="attrs" v-on="on">
                                {{ truncateByWords(item.Producto.Nombre, 3) | capitalize }}
                            </span>
                        </template>
                        <span>{{item.Producto.Nombre | capitalize}}</span>
                    </v-tooltip>
            </template>

            <template v-slot:[`item.Total`]="{ item }">
                {{ parseFloat(item.Total).toFixed(2) }}
            </template>

        </v-data-table>

        <v-row class="justify-end mt-2">
            <v-col cols="6" sm="4" md="3">
                <v-text-field
                    label="Total Seguros Servicio"
                    hide-details="auto"
                    dense
                    outlined
                    readonly
                    :value="totalSeguro"
                >
                </v-text-field>
            </v-col>
            <v-col cols="6" sm="4" md="3">
                <v-text-field
                    label="Total a Pagar en Servicios"
                    hide-details="auto"
                    dense
                    :value="totalServicio"
                    outlined
                    readonly
                >
                </v-text-field>
            </v-col>
            
        </v-row>
    
    </v-container>
    
</template>

<script>

export default {
    props: {
        ordenes: { type: Array, default: () => [] },
        cabecera: { type: Object, default: null }
        //loading: { type: Boolean, default: false }
    },

    data() {
        return {
            headers: [
                { text: 'F. Atención', value:'FechaCreacion', align: 'center'},
                { text: 'Punto Carga', value:'PuntoCarga.Descripcion', align: 'center'},
                { text: 'N° Documento', value:'NroComprobante', align: 'center'},
                { text: 'Código', value:'Producto.Codigo', align: 'center'},
                { text: 'Descripción',align: 'center', value:'Producto.Nombre', width: '200px'},
                { text: 'Cantidad', value:'Cantidad', align: 'center'},
                { text: 'P. Unitario', value:'Precio', align: 'center'},
                { text: 'SubTotal', value:'Total', align: 'center'},
                { text: 'C. SIS', value:'CantidadSis', align: 'center'},
                { text: 'P. SIS', value:'PrecioSis', align: 'center'},
                { text: 'I. SIS', value:'ImporteSis', align: 'center'},
                { text: 'C. SOAT', value:'CantidadSoat', align: 'center' },
                { text: 'P. SOAT', value:'PrecioSoat', align: 'center'},
                { text: 'I. SOAT', value:'ImporteSoat', align: 'center'},
                { text: 'Convenio', value:'EsConvenio', align: 'center'},
                { text: 'C. Convenio', value:'CantidadConv', align: 'center'},
                { text: 'P. Convenio', value:'PrecioConv', align: 'center'},
                { text: 'I. Convenio', value:'ImporteConv', align: 'center'},
                //{ text: 'Imp.EXO'},*/
                { text: 'A Pagar', value:'CantPag', align: 'center'},
                { text: 'Total Pagar', value:'TotalPag', align: 'center'},
                //{ text: 'CantidadDevuelta'},
                { text: 'Estado', value:'Estado.Descripcion', align: 'center'},
                /*{ text: 'DocReembolso'},
                { text: 'Serv.Internamiento'},*/
                { text: 'N° Orden', value:'IdOrden', align: 'center'},
                { text: 'N° Comprobante', value:'Comprobante', align: 'center'},
                { text: 'Producto/Plan', value:'Financiamiento.Descripcion', align: 'center'},
                /*{ text: 'Descripción'},
                { text: 'MovNumero'},
                { text: 'MovTipo'},
                { text: 'IdTipoConceptoFarmacia'},*/
                // { text: 'IdServicioDeEstancia', value:'Servicio.IdServicio'},
                { text: 'Servicio Estancia', value:'Servicio.Nombre', width: '200px'},
                /*{ text: 'NroDocumento'},
                { text: 'ComoSeTrabajaEnEstadoCuenta'},*/
                // { text: 'IdOrdenPago', value:'OrdenPago.idOrdenPago'},
                { text: 'Fecha Despacho', value:'FechaDespacho', align: 'center'},
                /*{ text: 'CantidadEstancia'},
                { text: 'PrecioEstancia'},*/

            ],

            items: [],
            loading: null,

            //items = [],
        }
    },

    computed: {
        totalServicio(){
            let total = 0.00;
            this.ordenes.forEach(orden => {
                if(this.cabecera.IdTipoFinanciamiento == 1 ){ // particular
                    total+= parseFloat(orden.TotalPag)
                }
                 
            });
            return total.toFixed(2);
        },
        totalSeguro(){
            let total = 0.00;
            this.ordenes.forEach(orden => {
                if(this.cabecera.GeneraPago != 1){
                    if (this.cabecera.GeneraPago == 2) { // sis
                        total+= parseFloat(orden.ImporteSis)
                    }
                    if(this.cabecera.GeneraPago == 3){ // todo soat
                        total+= parseFloat(orden.ImporteSoat)
                    }
                    if(this.cabecera.GeneraPago == 4){ // convenio
                        total+= parseFloat(orden.ImporteConv)
                    }
                    
                }
            });
            return total.toFixed(2);
        }
    },

    methods: {
        truncateByWords(text, limit) {
        let words = text.split(' ');
        let truncatedText = words.slice(0, limit).join(' ');
        if (words.length > limit) {
            truncatedText += '...';
        }
        return truncatedText;
    }
    }
}
</script>

<style scoped>
    .v-list-item__content {
        padding: 0px 0px 0px 0px !important;
    }
</style>