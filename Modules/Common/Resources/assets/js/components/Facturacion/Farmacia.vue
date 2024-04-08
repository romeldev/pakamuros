<template>
    <v-container v-if="data.length > 0">
        <v-data-table class="mt-4"  :headers="headers" :items="data" :loading="loading" :items-per-page="5"
            mobile-breakpoint="0" density="compact">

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
   
        <v-row class="justify-end">
            <v-col cols="4" sm="3">
                <v-text-field
                    label="Total Seguros Farmacia"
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
                    label="Total a Pagar en Farmacia"
                    hide-details="auto"
                    dense
                    outlined
                    readonly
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
                { text: 'F. Atención', value:'FechaCreacion'},
                { text: 'Puntos de Carga', value:'PuntoCarga'},
                { text: 'N°Documnento', value:'NroComprobante'},
                { text: 'Código', value:'Producto.Codigo'},
                { text: 'Descripción', value:'Producto.Nombre', width: '250px'},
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
                { text: 'CantidadDevuelta', value:'CantidadDevuelta'},
                /*{ text: 'CantidadConv'},
                { text: 'PrecioConv'},
                { text: 'ImporteConv'},
                { text: 'Imp.EXO'},*/
                { text: 'Cant.Pagar', value:'CantPag'},
                { text: 'Tot.Pagar', value:'TotalPag'},
                //{ text: 'CantidadDevuelta'},*/
                { text: 'Estado', value:'Estado'},
                //{ text: 'DocReembolso'},
                { text: 'NombreServicio', value:'Almacen.descripcion', width: '250px'}, //
                { text: 'N°Comprobante', value:'Comprobante'},
                { text: 'Producto/Plan', value:'Financiamiento.Descripcion'},
                { text: 'MovNumero', value:'MovNumero'},
                { text: 'MovTipo', value:'MovTipo'},
                { text: 'IdServicioDeEstancia', value:'Servicio.IdServicio'},
                { text: 'ServicioDeEstancia', value:'Servicio.Nombre', width: '250px'},
                { text: 'FechaDespacho', value:'FechaDespacho'},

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
                //if(orden.Financiamiento.IdTipoFinanciamiento == 1 ){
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