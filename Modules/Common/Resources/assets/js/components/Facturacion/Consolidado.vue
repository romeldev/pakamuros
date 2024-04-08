<template>
    <v-container v-if="consolidado.length > 0" class="text-center">
        <span style="display: inline-block;">Resumen por Punto de Carga</span>
        <v-data-table class="mt-0"  :headers="headers" :items="consolidado" :items-per-page="5"
            mobile-breakpoint="0" density="compact">

            <template v-slot:[`item.Fecha`]="{ item }">
                {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
            </template>

            <template v-slot:[`item.Importe`]="{ item }">
                {{ parseFloat(item.Importe).toFixed(2) }}
            </template>

        </v-data-table>
   
        <v-row class="justify-end">
            <v-col cols="4" sm="3">
                <v-text-field
                    label="Saldo Final"
                    hide-details="auto"
                    dense
                    outlined
                    readonly
                    :value="saldoFinal"
                >
                </v-text-field>
            </v-col>
            
        </v-row>
    </v-container>

</template>

<script>

export default {
    props: {
        servicio: { type: Array, default: () => [] },
        farmacia: { type: Array, default: () => [] },
        cabecera: { type: Object, default: null }
    },

    data() {
        return {
            headers: [
                { text: 'Puntos de Carga', value:'PuntoCarga'},
                { text: 'Fecha', value:'Fecha'},
                { text: 'N°Documnento', value:'NroDocumento'},
                { text: 'NombreServicio', value:'NombreServicio', width: '250px'}, //
                { text: 'Importe', value:'Importe'},
                { text: 'Receta', value:'Receta'},

            ],

        }
    },

    computed:{
        consolidado(){
            let items = []
            this.servicio.forEach(s => {
                items.push({
                    'Tipo'          : 'S',
                    'IdOrden'       : s.IdOrden,
                    //'IdPuntoCarga'  : s.PuntoCarga.IdPuntoCarga,
                    'PuntoCarga'    : s.PuntoCarga.Descripcion,
                    'Fecha'         : s.FechaCreacion,
                    'NroDocumento'  : s.NroComprobante,
                    'NombreServicio': s.Servicio.Nombre,
                    'Importe'       : this.cabecera.IdTipoFinanciamiento == 2 ? s.Total : s.TotalPag,
                    'Receta'        : '',

                });
            })


            const venta = this.farmacia.reduce((result , current)=>{
                const key = current.MovNumero + '-' + current.MovTipo;
                if (!result[key]) {
                    result[key] = { 
                        MovNumero: current.MovNumero, 
                        MovTipo: current.MovTipo, 
                        TotalPrecio: 0,
                        Fecha: current.Fecha,
                        PuntoCarga: current.PuntoCarga,
                        NroDocumento: current.NroComprobante,
                        NombreServicio: current.Servicio.Nombre,
                        Recceta: '',

                    };
                }
                if (this.cabecera.GeneraPago == 2) { //SIS
                    result[key].TotalPrecio += parseFloat(current.ImporteSis)
                }
                if(this.cabecera.GeneraPago == 3){ // SOAT
                    result[key].TotalPrecio += parseFloat(current.ImporteSoat)
                }
                if (this.cabecera.GeneraPago == 1) { // PARTICULAR
                    result[key].TotalPrecio += parseFloat(current.Total)
                }
                
                return result;

            },{})
            const resultado = Object.values(venta);

            resultado.forEach(f => {
                items.push({
                    'Tipo'          : 'F',
                    'MovNumero'     : f.MovNumero,
                    'MovTipo'       : f.MovTipo,
                    'PuntoCarga'    : f.PuntoCarga,
                    'Fecha'         : f.Fecha,
                    'NroDocumento'  : f.NroDocumento,
                    'NombreServicio': f.NombreServicio,
                    'Importe'       : f.TotalPrecio,
                    'Receta'        : f.Recceta,

                });
            });

            return items;

        },

        saldoFinal(){
            let total = 0.00;
            this.consolidado.forEach(consolidado => {
                //if(orden.Financiamiento.IdTipoFinanciamiento == 1 ){
                //if(this.cabecera.IdTipoFinanciamiento == 1 || this.cabecera.IdTipoFinanciamiento == 2 ){ // particular
                    total+= parseFloat(consolidado.Importe)
                //}
                 
            });
            return total.toFixed(2);
        },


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