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
                <template v-slot:[`item.nombreProducto`]="{ item, index }">
                    <input type="text" v-model="item.nombreProducto" :disabled="habilita" />
                </template>
                <template v-slot:[`item.FechaVencimiento`]="{ item, index }">
                    <input type="date" v-model="item.FechaVencimiento" :disabled="habilita" />
                </template>
                <template v-slot:[`item.idTipoSalidaBienInsumo`]="{ item, index }">
                    <textarea rows="1" v-model="item.idTipoSalidaBienInsumo"  :disabled="habilita" />
                </template>
                <template v-slot:[`item.Cantidad`]="{ item, index }">
                    <input type="number" v-model="item.Cantidad"   :readonly="action !='edit'" />
                </template>
                <template v-slot:[`item.PrecioDistribucion`]="{ item, index }">
                    <input type="number" v-model="item.Precio" :disabled="habilita" />
                </template>
                <template v-slot:[`item.RegistroSanitario`]="{ item, index }">
                    <textarea rows="1" v-model="item.RegistroSanitario"/>
                </template>
                <template v-slot:[`item.Lote`]="{ item, index }">
                    <textarea rows="1" v-model="item.Lote" />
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
        },
        
        form_detalle: {
            type: Array,
            required: true,
        },
     
        handleChange: Function

        
    },

    data() {
    
        return {
            cab:null,
            habilita: true, //disabled
            headers: [
               // { text: "Lote.", value: "Lote", sortable: false, "width": "5rem" },
                { text: "Nombre P.", value: "nombreProducto", sortable: false, "width": "5rem" },
                { text: "Fecha Venc.", value: "FechaVencimiento", sortable: false, "width": "5rem" },
                { text: "Tipo", value: "idTipoSalidaBienInsumo", sortable: false, "width": "10rem" },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "total", sortable: false, "width": "5rem" },
                { text: "Registro Sanit.", value: "RegistroSanitario", sortable: false, "width": "7rem" },
                { text: "Lote", value: "Lote", sortable: false, "width": "5rem" },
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
    //     removeDetail(index) {
    //         let rm = this.form.splice(index, 1);
    //        //metodo para eliminar
    //        //validar => id
    //        if(index.idCabeceraDetalle == undefined){
    //         //registrando
    //        }else{
    //         //edit
    //         let id = index.idCabeceraDetalle;
    //         //metodo para eliminar;

    //        }
    //        //back if(id != 'nodeleted'){ eliminar }
    //        console.log('index--->',index.idCabeceraDetalle
           
    //    )
                //     },
            removeDetail(index) {
            // Suponiendo que 'idCabeceraDetalle' es el identificador del detalle que quieres eliminar
            let idCabeceraDetalle = index.idCabeceraDetalle;
            let idprod = index.idProducto
            let cantidad = index.Cantidad
            let cabecera = this.form_detalle;
            
            cabecera.forEach(cab => {
                if(cab.idProducto == idprod){
                    cab.Cantidad = cab.Cantidad - cantidad;
                }
            });

            // Realizar la solicitud para eliminar el detalle al backend
            if (idCabeceraDetalle !== undefined) {
                // axios.delete(`/farmacia/inventario/${idCabeceraDetalle}`)
                axios.get(`/farmacia/destroyD/${idCabeceraDetalle}`)
                    .then(response => {
                        // Manejar la respuesta del servidor, si es necesario
                        console.log(response.data); // Puedes imprimir la respuesta del servidor en la consola

                        // Eliminar el detalle localmente en el formulario después de la respuesta exitosa del servidor
                        this.form.forEach((frm,indice) => {
                            if(frm.idCabeceraDetalle === index.idCabeceraDetalle){
                                this.form.splice(indice, 1);
                            }
                        });

                        
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            } else {
                // Si no hay un id definido, simplemente elimina el detalle localmente en el formulario
                this.form.splice(index.cont, 1);
            }
        },
        
                async getData(resetPage = true) {
                    if (resetPage) this.page = 1
                    try {
                        this.loading = true
                        this.items = []
                        const params = {
                            ...this.filtro.data(),
                            tipoPrecioNiNs: this.tipoPrecioNiNs,
                            itemsPerPage: this.itemsPerPage,
                            page: this.page,
                            service: 'medicamentos'
                        }
                        const { data } = await axios.get(`/farmacia/common`, { params })
                        this.items = data.data
                        this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page
                    } catch (error) {
                        this.$toast('error', error.message)
                    } finally {
                        this.loading = false
                    }
                },
            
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
