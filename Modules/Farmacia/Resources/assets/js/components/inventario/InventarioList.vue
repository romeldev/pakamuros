<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="success" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <!-- <v-col md="2">
                        <v-autocomplete label="Farmacia" :items="almacenes" v-model="form.idAlmacen" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col> -->
                    <!-- <v-col md="2">
                        <v-autocomplete label="Concepto" :items="meta.conceptos" v-model="form.conceptoId" hide-details
                            dense outlined clearable></v-autocomplete>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="N° Comprobante" v-model="form.comprobante" hide-details dense outlined
                            clearable @keydown.enter="getData()" placeholder="B001-000000">
                        </v-text-field>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="N° Movimiento" v-model="form.movNumero" hide-details dense
                            v-mask="'################'" outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="N° Documento" v-model="form.documentoNumero" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="N° Cuenta" v-model="form.idCuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col> -->
                    <!-- <v-spacer></v-spacer> -->
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form">

                <template #actions="{ item }">
                    <CDataActionsDial :hiddeEdit="item.estadoI === 'Cerrado'" @click="$emit('click:crud', $event, item)"
                        :permissions="permissions">
                    </CDataActionsDial>
                </template>
                <!-- <v-list dense>
                    <v-list-item @click="clickCrud('show', item)">
                        <v-list-item-title>Ver</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="clickCrud('edit', item )">
                        <v-list-item-title>Editar</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="clickCrud('delete', item )">
                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                    </v-list-item>
                </v-list> -->

                
           </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
         apiUrl: "/farmacia/inventario",
        // apiResource: '/farmacia/inventario',
        title: "INVENTARIOS",
        icon: "mdi-clipboard-arrow-down-outline",
        permissions: "NI",
        loading: false,
        form: new Form({
            idAlmacen: null,
            idEstadoInventario:null,
            FechaModificacion:null,
            estadoI:null,
          //  almacenId: null,
            // conceptoId: null,
            // comprobante: null,
            // movNumero: null,
            // documentoNumero: null,
            // idCuenta: null,
          
        }),
        meta: [],
        headers: [
            { text: 'N° Inventario', value: 'numeroInventario', align: 'center' },
            { text: 'Almacén', value: 'nombreAlmacen', align: 'left'},
            { text: 'Fecha Creación', value: 'FechaCreacion', align: 'center' },
            { text: 'Estado', value: 'estadoI', align: 'center'},
           // { text: 'Estado', value: 'estadoI'},
            { text: 'Acciones', value: 'actions', sortable: false, "width": "1rem", align: 'center' },
        ],
    }),
    mounted() {
        this.getData()
    },
    computed: {
        ...mapState({
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
        }),
        // headersComp() {
        //     let headers = this.headers;
        //     if (this.form.almacenId) {
        //         headers = headers.filter(x => x.value != 'AlmacenDestino');
        //     }
        //     return headers;
        // },
        headersComp() {
            let headers = this.headers;
            if (this.form.idAlmacen) {
                headers = headers.filter(x => x.value != 'idAlmacen');
            }
            return headers;
        },
    },
    created() {
        this.getMaestras();
       this.getData();
    },
    methods: {
        ...mapActions({
            getMaestras: "farmacia/maestras/FETCH_MAESTRAS",
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),

        clickCrud(action='create', item=null){
            console.log('prueba1',item)
            this.$emit('click:crud',{action, item})
            
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        // getData(reset = true) {
        //     this.$nextTick(() => {
        //         this.$refs.dataTable.getRecords(reset)
        //     });
        // },
        // async getResources() {
        //     try {
        //         this.form.busy = true;
        //         let { data } = await this.fetchCommon('getListNotaIngreso');
        //         this.meta = data;
        //     } catch (error) {
        //         this.$toast2('error', error);
        //     } finally {
        //         this.form.busy = false;
        //     }
        // },
        // ticket(item) {
        //     let url = `${this.apiUrl}/${item.MovNumero}/ticket`
        //     this.$refs.PrintTicket.open(url)
        // },
        hiddeDelete(item){
            return item.EstadoId == 0 || ([4, 19].includes(item.IdTipoConcepto));
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSelectForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
               // this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },
        async getData(resetPage=true) {
              if(resetPage) this.page = 1
              try {
                 this.loading = true
                  const params = {
                     ...this.form.data(),
                   itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
               const {data} = await axios.get(`${this.apiUrl}`, {params}) 
                this.items = data.data
                console.log('holaGetD',this.items)
               this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
               // this.$toast('error', error.message)
             } finally {
                  this.loading = false
             }
         },
         updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
                console.log('holaaaa'+foundIndex)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.idInventario == item.idInventario)
                this.items.splice(foundIndex, 1)
                
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.idInventario == item.idInventario)
                this.items.splice(foundIndex, 1, item)
                console.log('hola'+foundIndex)
                
            }else{
                this.getData()
            }
        },

    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
