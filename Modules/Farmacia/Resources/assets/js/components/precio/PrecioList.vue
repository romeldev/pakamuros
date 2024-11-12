<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable @click:create="$emit('click:crud')" :crud="$can(permissions, 'A')">
                <template #body.append>
                    <v-col cols="12" md="2">
                        <v-text-field label="Código" v-model="form.Codigo" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Nombre" v-model="form.Nombre" hide-details dense outlined clearable
                            @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form">

                <template slot="Nombre" slot-scope="{ item }">
                    {{ item.Nombre | capitalize }}
                </template>
                <template slot="Codigo" slot-scope="{ item }">
                    {{ item.Codigo | capitalize }}
                </template>
                <template slot="PrecioCompra" slot-scope="{ item }">
                    {{ formatPrice(item.PrecioCompra) }}
                </template>
                <template slot="PrecioDistribucion" slot-scope="{ item }">
                    {{ formatPrice(item.PrecioDistribucion) }}
                </template>
                <template slot="PrecioVenta" slot-scope="{ item }">
                    {{ formatPrice(item.PrecioVenta) }}
                </template>
                <template slot="PrecioDonacion" slot-scope="{ item }">
                    {{ formatPrice(item.PrecioDonacion) }}
                </template>
                <!-- <template slot="fecha" slot-scope="{ item }">
                    {{ formatDate(item.fecha) }}
                </template> -->
                
                <template #fecha="{ item }">
                    {{ $moment(item.fecha, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
   
                <template #actions="{ item }">
                    <CDataActionsDial  :hiddeEdit="true" :hiddeDelete="true"  @click="$emit('click:crud', $event, item)" :permissions="permissions">
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket renf="PrintTicket" />
            <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
            </CModalFarmInsumo>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/precio",
        title: "Precios Históricos",
        icon: "mdi-cash",
        permissions: "FarmAlmacen",
        items: [],
            page: 1,
            loading: false,
        form: new Form({
            idEstado: null,
            Codigo: null,
            Nombre: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'Fecha', value: 'fecha' },
            { text: 'Código', value: 'Codigo' },
            { text: 'Nombre', value: 'Nombre' },
            { text: 'PrecioCompra', value: 'PrecioCompra' },
            { text: 'PrecioDistribución', value: 'PrecioDistribucion' },
            { text: 'PrecioVenta', value: 'PrecioVenta' },
            { text: 'PrecioDonación', value: 'PrecioDonacion' },
            // { text: 'idHistPrecio', value: 'idHistPrecio' },
            { text: '', value: 'actions', width: '2rem' },
        ],
    }),
    computed: {
        headersComp() {
            let headers = this.headers;
            return headers;
        },
    },
    created() {
        // this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        formatPrice(value) {
            return parseFloat(value).toFixed(4);
        },
        formatDate(value) {
            if (!value) return ''; // Retornar vacío si no hay valor
            const date = new Date(value);
            const day = String(date.getDate()).padStart(2, '0'); // Asegurarse de que el día tenga dos dígitos
            const month = String(date.getMonth() + 1).padStart(2, '0'); // Los meses comienzan desde 0
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        },
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item });
            if (action === 'show') {
                this.loadItemData(item);
            }
        },

        clearForm() {
            // Reiniciar los valores del formulario
            this.form.Codigo = null;
            this.form.Nombre = null;
            // this.form.idProducto = null; // Limpia todos los campos relevantes
            this.items = [];  // Opcional: limpiar la lista de elementos
            this.getData(); // Volver a cargar los datos después de limpiar el formulario
        },
        loadItemData(item) {
            console.log('Cargando datos para:', item);
        },

        print(formato) {
            let params = QueryString.stringify(this.form.data());
            let url = `${this.apiUrl}/export/${formato}?${params}`;
            if (formato === 'pdf') {
                this.$refs.PrintTicket.open(url);
            } else {
                window.open(url, '_blank');
            }
        },
        selectedInsumo(event) {
            this.form.codigo = event.Codigo;
        },
        updateItem({ action, item }) {
            if (action === 'create') {
                this.items.unshift(item);
            } else if (action === 'delete') {
                const foundIndex = this.items.findIndex(x => x.idHistPrecio === item.idHistPrecio);
                this.items.splice(foundIndex, 1);
            } else if (action === 'edit') {
                const foundIndex = this.items.findIndex(x => x.idHistPrecio === item.idHistPrecio);
                this.items.splice(foundIndex, 1, item);
                console.log('Elemento editado en el índice:', foundIndex);
            } else {
                this.getData();
            }
        },
        // async getData(resetPage=true) {
        //       if(resetPage) this.page = 1
        //       try {
        //          this.loading = true
        //           const params = {
        //              ...this.form.data(),
        //            itemsPerPage: this.itemsPerPage,
        //             page: this.page,
        //         }
        //        const {data} = await axios.get(`${this.apiUrl}`, {params}) 
        //         this.items = data.data
        //         console.log('holaGetD',this.items)
        //        this.pageCount = data.data.length==0? 0: data.meta.last_page
        //     } catch (error) {
        //      } finally {
        //           this.loading = false
        //      }
        //  },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
