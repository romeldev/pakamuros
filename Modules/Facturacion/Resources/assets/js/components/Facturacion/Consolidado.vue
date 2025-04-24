<template>
    <v-container v-if="consolidado.length > 0" class="text-center">
        <span style="display: inline-block;">Resumen por Punto de Carga</span>
        <v-data-table class="mt-2 rounded elevation-2" dense disable-sort :headers="headers" :items="consolidado" :items-per-page="5"
            density="compact">

            <template v-slot:[`item.Fecha`]="{ item }">
                {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
            </template>

            <template v-slot:[`item.Importe`]="{ item }">
                {{ parseFloat(item.Importe).toFixed(2) }}
            </template>

        </v-data-table>
   
        <v-row class="justify-end mt-2">
            <v-col cols="6" sm="4" md="3">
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
                { text: 'Punto Carga', value:'PuntoCarga', align: 'center'},
                { text: 'Fecha', value:'Fecha', align: 'center'},
                { text: 'N° Documento', value:'NroDocumento', align: 'center'},
                { text: 'Nombre Servicio', value:'NombreServicio', width: '200px'}, //
                { text: 'Importe', value:'Importe', align: 'center'},
                { text: 'Receta', value:'Receta', align: 'center'},

            ],

        }
    },

    computed:{
        consolidado(){
            let items = []
            let itemsMap = {};
            this.servicio.forEach(s => {

                let nroDocumento = s.NroComprobante;
                if (itemsMap[nroDocumento]) {
                    itemsMap[nroDocumento].Importe += this.devolverImporte(s);
                } else {
                    itemsMap[nroDocumento] = {
                        'Tipo': 'S',
                        'IdOrden': s.IdOrden,
                        'PuntoCarga': s.PuntoCarga.Descripcion,
                        'Fecha': s.FechaCreacion,
                        'NroDocumento': nroDocumento,
                        'NombreServicio': s.Servicio.Nombre,
                        'Importe': this.devolverImporte(s),
                        'Receta': ''
                    };
                }

            });
            const servicio = Object.values(itemsMap);

            servicio.forEach(s => {
                items.push({
                    'Tipo'          : 'S',
                    'IdOrden'       : s.IdOrden,
                    'PuntoCarga'    : s.PuntoCarga,
                    'Fecha'         : s.Fecha,
                    'NroDocumento'  : s.NroDocumento,
                    'NombreServicio': s.NombreServicio,
                    'Importe'       : s.Importe,
                    'Receta'        : '',

                });
            });


            // farmacia

            const venta = this.farmacia.reduce((result , current)=>{
                const key = current.MovNumero + '-' + current.MovTipo;
                if (!result[key]) {
                    result[key] = { 
                        MovNumero: current.MovNumero, 
                        MovTipo: current.MovTipo, 
                        Total: 0,
                        Fecha: current.Fecha,
                        PuntoCarga: current.PuntoCarga,
                        NroDocumento: current.NroComprobante,
                        NombreServicio: current.Servicio.Nombre,
                        Recceta: '',

                    };
                }
                if (this.cabecera.GeneraPago == 2) { //SIS
                    result[key].Total += parseFloat(current.ImporteSis)
                }
                if(this.cabecera.GeneraPago == 3){ // SOAT
                    result[key].Total += parseFloat(current.ImporteSoat)
                }
                if(this.cabecera.GeneraPago == 4){ // SOAT
                    result[key].Total += parseFloat(current.ImporteConv)
                }
                if (this.cabecera.GeneraPago == 1) { // PARTICULAR
                    result[key].Total += parseFloat(current.TotalPag)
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
                    'Importe'       : f.Total,
                    'Receta'        : f.Recceta,

                });
            });

            return items;

        },

        saldoFinal(){
            let total = 0.00;
            this.consolidado.forEach(consolidado => {
                total+= parseFloat(consolidado.Importe)  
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
        },

        devolverImporte(data){

            let total = 0
            switch (this.cabecera.GeneraPago) {
                case 1:
                    total+= parseFloat(data.TotalPag)
                    break;
                case 2:
                    total+= parseFloat(data.ImporteSis)    
                    break;

                case 3:
                    total+= parseFloat(data.ImporteSoat)
                    break;

                case 4:
                    total+= parseFloat(data.ImporteConv)
                    break;
            
                default:
                    break;
            }
            return total;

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