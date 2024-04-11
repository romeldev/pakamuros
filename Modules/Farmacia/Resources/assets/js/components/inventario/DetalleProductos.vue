<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <!-- <b>DETALLE PRODUCTOS</b> -->
             <b style="margin-bottom: 25px;"></b>
     
            <!-- <v-btn x-small rounded class="primary ml-3" @click="openBuscarMedicamento()">
                Buscar
            </v-btn> -->
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="form" disable-filtering disable-pagination
                disable-sort hide-default-footer>
                <!-- <template v-slot:[`item.Lote`]="{ item, index }">
                    <textarea rows="1" v-model="item.Lote"/>
                </template> -->
                <template v-slot:[`item.FechaVencimiento`]="{ item, index }">
                    <textarea rows="1" v-model="item.FechaVencimiento"/>
                </template>
                <template v-slot:[`item.IdTipoSalidaBienInsumo`]="{ item, index }">
                    <textarea rows="1" v-model="item.IdTipoSalidaBienInsumo"/>
                </template>
                <template v-slot:[`item.Cantidad`]="{ item, index }">
                    <textarea rows="1" v-model="item.Cantidad"/>
                </template>
                <template v-slot:[`item.PrecioDistribucion`]="{ item, index }">
                    <textarea rows="1" v-model="item.PrecioDistribucion"/>
                </template>
                <template v-slot:[`item.RegistroSanitario`]="{ item, index }">
                    <textarea rows="1" v-model="item.RegistroSanitario"/>
                </template>

              
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn @click="removeDetail(item)" icon small>
                        <v-icon>mdi-delete-empty-outline</v-icon>
                    </v-btn>
                </template>
                <!-- <template #actions="{ item }">
                    <v-btn icon @click="removeDetail(item.idx_xyz)" x-small :disable="readonly">
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template> -->
            </v-data-table>
        </v-card-text>

        <!-- <BuscarMedicamento ref="BuscarMedicamento" @click:select="handleBuscarMedicamento" :closeAfterSelect="false" /> -->
    </v-card>
</template>

<script>
// import BuscarMedicamento from './BuscarMedicamento.vue'
export default {
    components: {
        // BuscarMedicamento
    },

    props: {
        form: {
            type: Array,
            required: true,
        },

        detallePr: {
            type: Array,
            default: () => []
        }
    },

    data() {
    
        return {
            cab:null,
            headers: [
               // { text: "Lote.", value: "Lote", sortable: false, "width": "5rem" },
                { text: "Fecha Venc.", value: "FechaVencimiento", sortable: false, "width": "5rem" },
                { text: "Tipo", value: "IdTipoSalidaBienInsumo", sortable: false, "width": "10rem" },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "PrecioDistribucion", sortable: false, "width": "5rem" },
                { text: "Total", value: "total", sortable: false, "width": "5rem" },
                { text: "Registro Sanit.", value: "RegistroSanitario", sortable: false, "width": "7rem" },
              //  { text: "", value: "actions", sortable: false, "width": "24px" }
               { text: '', value: 'actions', width: 60, align: 'right' }
            ],
        }
    },

watch: {
    form: {
        handler(newVal, oldVal) {
            // Verificar si form tiene elementos y actualizar cab con el primer registro de item.Cantidad
            if (newVal.length > 0) {
                this.cab = newVal[newVal.length - 1].nombreDistribucion;
                // this.cab = newVal[0].nombreDistribucion;
            }
        },
        immediate: true // Para que se ejecute el watcher inmediatamente después de la creación del componente
    }
},


    methods: {
        removeDetail(index) {
            let rm = this.form.splice(index, 1);
           
        }
     
    }
}

</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;

    text-align-last: center !important;

    background: rgb(211, 211, 211);
}

.input-cell:focus {
    border: solid;
    border-width: 1px !important;
    border-color: #2B81D6 !important
}

.input-invalid {
    border: solid;
    border-width: 1px !important;
    border-color: red !important
}
</style>
