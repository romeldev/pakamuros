<template>
    <v-container v-if="data.length > 0">
        <v-data-table class="mt-2 rounded elevation-2" dense disable-sort :headers="headers" :items="data" :loading="loading" :items-per-page="5"
            density="compact">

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
                                {{ truncateByWords(item.Producto.Nombre, 6) | capitalize }}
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
                    label="Total Seguros Farmacia"
                    hide-details="auto"
                    dense outlined readonly
                    :value="totalSeguro"
                >
                </v-text-field>
            </v-col>
            <v-col cols="6" sm="4" md="3">
                <v-text-field
                    label="Total a Pagar en Farmacia"
                    hide-details="auto"
                    dense outlined readonly
                    :value="totalFarmacia"
                >
                </v-text-field>
            </v-col>
            
        </v-row>
    </v-container>

</template>

<script>

export default {
    props: {
        data: { type: Array, default: () => [] },
        cabecera: { type: Object, default: null }
        //loading: { type: Boolean, default: false }
    },

    data() {
        return {
            headers: [
                { text: 'F. Atención', value:'FechaCreacion', align: 'center'},
                { text: 'Punto Carga', value:'PuntoCarga', align: 'center'},
                { text: 'N° Documento', value:'NroComprobante', align: 'center'},
                { text: 'Código', value:'Producto.Codigo', align: 'center'},
                { text: 'Descripción', value:'Producto.Nombre', width: '200px'},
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
                { text: 'C. Devuelta', value:'CantidadDevuelta', align: 'center'},
                /*{ text: 'CantidadConv'},
                { text: 'PrecioConv'},
                { text: 'ImporteConv'},
                { text: 'Imp.EXO'},*/
                { text: 'A Pagar', value:'CantPag', align: 'center'},
                { text: 'Total Pagar', value:'TotalPag', align: 'center'},
                //{ text: 'CantidadDevuelta'},*/
                { text: 'Estado', value:'Estado', align: 'center'},
                //{ text: 'DocReembolso'},
                { text: 'Nombre Servicio', value:'Almacen.descripcion', width: '200px'}, //
                { text: 'N° Comprobante', value:'Comprobante', align: 'center'},
                { text: 'Producto/Plan', value:'Financiamiento.Descripcion', align: 'center'},
                { text: 'N° Movimiento', value:'MovNumero', align: 'center'},
                { text: 'T. Movimiento', value:'MovTipo', align: 'center'},
                // { text: 'IdServicioDeEstancia', value:'Servicio.IdServicio'},
                { text: 'Servicio Estancia', value:'Servicio.Nombre', width: '200px'},
                { text: 'Fecha Despacho', value:'FechaDespacho', align: 'center'},

            ],

            items: [],
            loading: null,

            //items = [],
        }
    },

    computed:{
        totalFarmacia(){
            let total = 0.00;
            this.data.forEach(farmacia => {
                if(this.cabecera.GeneraPago == 1 ){ // particular
                    total+= parseFloat(farmacia.TotalPag)
                }
                 
            });
            return total.toFixed(2);
        },
        totalSeguro(){
            let total = 0.00;
            this.data.forEach(farmacia => {
                if(this.cabecera.GeneraPago != 1){
                    if (this.cabecera.GeneraPago == 2) { // sis
                        total+= parseFloat(farmacia.ImporteSis)
                    }
                    if(this.cabecera.GeneraPago == 3){ // todo soat
                        total+= parseFloat(farmacia.ImporteSoat)
                    }
                    if(this.cabecera.GeneraPago == 4){ // convenio
                        total+= parseFloat(farmacia.ImporteConv)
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
    .v-data-table .v-data-table__wrapper .v-data-table__body .v-data-table__cell.descripción {
        vertical-align: top;
    }
</style>