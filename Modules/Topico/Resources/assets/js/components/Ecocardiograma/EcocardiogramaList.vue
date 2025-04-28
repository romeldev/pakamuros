<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-btn rounded class="ml-1" small icon color="primary"
                @click="clickCrud('create')">
            <!--  && !tieneAlta -->
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <!-- v-if="items.length > 0" -->
            <v-row dense>
                <v-col cols="12">
                    <v-data-table 
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded mt-2 mb-2"
                    >
                        <template v-slot:[`item.Estado`]="{ item }">
                            <v-chip x-small outlined :color="chipColor(item.Estado)">
                                {{ chipLabel(item.Estado) }}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generateSolicitud(item)">
                                        <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                            Imprimir
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100, 500]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="5"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    components: {
    },
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'mdi-heart-cog',
            title: 'ECOCARGIOGRAMA',
            apiResource: '/topico/ecocardiograma',
            loading: false,

            headers: [
                // { text: 'ID', value: 'IdCardiograma', align: 'center' },
                { text: 'Firma', value: 'Firma', align: 'center', width: '60px' },
                // { text: 'N° Cuenta', value: 'IdAtencion', align: 'center' },
                { text: 'Fecha Registro', value: 'FechaRegistro', align: 'center', width: '110px' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Usuario Solicitud', value: 'nombreUsuario', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
            }),

            items: [],
            itemsLoaded: false,
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        }
    },
    mounted() {
        this.getData()
    },
    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
    },
    methods: {

        chipColor(estado) {
            const colores = {
                0: "primary",  // Pendiente → Azul
                1: "orange",   // En Proceso → Naranja
                2: "green"     // Finalizado → Verde
            };
            return colores[estado] ?? "cyan"; // Si es null u otro valor, color warning
        },
        chipLabel(estado) {
            const etiquetas = {
                0: "Solicitado",
                1: "En Proceso",
                2: "Finalizado"
            };
            return etiquetas[estado] ?? "Sin estado"; // Si es null, mostrar "Sin estado"
        },
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                    // IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.itemsLoaded = true
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdCardiograma==item.IdCardiograma)
                // this.items.splice(index, 1, item)
                this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdCardiograma==item.IdCardiograma)
                // this.items.splice(index, 1)
                this.getData()
            }else{
                //this.items.unshift(item)
                //this.items.push(item)
                this.getData()
            }
        },
        generateSolicitud(item) {
            const url = `/topico/cardiologia/${item.IdCardiograma}/ecocardiograma`
            window.open(url, '_blank');
        },

    },
}
</script>

<style scoped>

</style>
