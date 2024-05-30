<template>
    <v-container v-if="ordenes.length > 0">
        <v-data-table class="mt-4"  :headers="headers" :items="ordenes" :loading="loading" 
            :items-per-page="5" mobile-breakpoint="0" density="compact">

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

        <v-row class="justify-end">
            <v-col cols="4" sm="3">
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
            <v-col cols="4" sm="3">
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
                { text: 'F. Atención', value:'FechaCreacion'},
                { text: 'Puntos de Carga', value:'PuntoCarga.Descripcion'},
                { text: 'N°Documnento', value:'NroComprobante'},
                { text: 'Código', value:'Producto.Codigo'},
                { text: 'Descripción',align: 'center', value:'Producto.Nombre', width: '250px'},
                { text: 'Cantidad', value:'Cantidad'},
                { text: 'Pr.Unit', value:'Precio'},
                { text: 'SubTotal', value:'Total'},
                { text: 'Can.SIS', value:'CantidadSis'},
                { text: 'Pr.SIS', value:'PrecioSis'},
                { text: 'Imp.SIS', value:'ImporteSis'},
                { text: 'Can.SOAT', value:'CantidadSoat' },
                { text: 'Pr.SOAT', value:'PrecioSoat'},
                { text: 'Imp.SOAT', value:'ImporteSoat'},
                { text: 'EsConvenio', value:'EsConvenio'},
                { text: 'CantidadConv', value:'CantidadConv'},
                { text: 'PrecioConv', value:'PrecioConv'},
                { text: 'ImporteConv', value:'ImporteConv'},
                //{ text: 'Imp.EXO'},*/
                { text: 'Cant.Pagar', value:'CantPag'},
                { text: 'Tot.Pagar', value:'TotalPag'},
                //{ text: 'CantidadDevuelta'},
                { text: 'Estado', value:'Estado.Descripcion'},
                /*{ text: 'DocReembolso'},
                { text: 'Serv.Internamiento'},*/
                { text: 'N° Orden', value:'IdOrden'},
                { text: 'N°Comprobante', value:'Comprobante'},
                { text: 'Producto/Plan', value:'Financiamiento.Descripcion'},
                /*{ text: 'Descripción'},
                { text: 'MovNumero'},
                { text: 'MovTipo'},
                { text: 'IdTipoConceptoFarmacia'},*/
                { text: 'IdServicioDeEstancia', value:'Servicio.IdServicio'},
                { text: 'ServicioDeEstancia', value:'Servicio.Nombre', width: '250px'},
                /*{ text: 'NroDocumento'},
                { text: 'ComoSeTrabajaEnEstadoCuenta'},*/
                { text: 'IdOrdenPago', value:'OrdenPago.idOrdenPago'},
                { text: 'FechaDespacho', value:'FechaDespacho'},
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
                //if(orden.Financiamiento.IdTipoFinanciamiento == 1 ){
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
                /*if(this.cabecera.GeneraPago == 2){ // todo soat
                    total+= parseFloat(orden.Total)
                }else {
                    total+= parseFloat(orden.TotalPag)
                } */ 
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