<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}

                    <v-btn icon @click="getData()" title="Buscar" class="ml-3">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>

                    <v-spacer></v-spacer>
                    <v-btn color="primary"
                        small rounded
                        @click="clickCrud()"
                        v-if="this.$canItem('AtencionesTriaje', 'Agregar')"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- Buscar -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                placeholder="Buscar filtro"
                                v-model="form.NroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoria')"
                                :error-messages="form.errors.get('NroHistoria')"
                                @search="getData()"
                                class="input-prepend"
                            >
                                <template #prepend>
                                    <div style="width: 150px;">
                                        <v-select dense outlined
                                            :items="filtros"
                                            placeholder="Filtro"
                                            v-model="form.BuscarPor"
                                            hide-details="auto"
                                            :error="form.errors.has('BuscarPor')"
                                            :error-messages="form.errors.get('BuscarPor')"
                                        ></v-select>
                                    </div>
                                </template>
                            </v-text-field>
                        </v-col>
                        <!-- Fecha -->
                        <!-- <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('Fecha')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col> -->
                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text class="px-0 py-0">
            <v-data-table
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.TriajeFecha`]="{ item }" >
                    {{ item.TriajeFecha | moment('DD/MM/YYYY H:mm')}}
                </template>
                <template v-slot:[`item.NombrePaciente`]="{ item }" >
                    {{ item.NombrePaciente | capitalize}}
                </template>
                <template v-slot:[`item.ServicioIngreso`]="{ item }" >
                    {{ item.ServicioIngreso | capitalize}}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y  v-if="$canItem('AtencionesTriaje', 'Consultar') || $canItem('AtencionesTriaje', 'Modificar') || $canItem('AtencionesTriaje', 'Eliminar')">

                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="generaReporte(item)" v-if="$canItem('Fuas', 'Consultar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-file</v-icon>
                                    Reporte
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('AtencionesTriaje', 'Consultar')">
                                <v-list-item-title>
                                    <v-icon left  color="blue">mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('AtencionesTriaje', 'Modificar')">
                                <v-list-item-title>
                                    <v-icon left color="green">mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('AtencionesTriaje', 'Eliminar')">
                                <v-list-item-title  class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-clipboard-account-outline',

            title: 'CONSENTIMIENTOS',

            loading: false,

            form: new Form({
                IdCuenta: null,
                BuscarPor: 'NroHistoria',
                NroHistoria: null,
                BuscarTexto: null,
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'N° Consentimiento', value: 'id' },
                // { text: 'N° Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'fecha_registro' },
                { text: 'N° Historia Clínica', value: 'NroHistoria' },
                // { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Cuenta Atencion', value: 'idCuentaAtencion' },
                // { text: 'Servicio', value: 'ServicioIngreso' },
                // { text: 'Tipo Financiamiento', value: 'FuenteFinanciamiento' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            pageOptions: [ 10, 25, 50, 100 ],

            filtros: [
                // { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroHistoria' },
                // { text: 'N° Archivo', value: 'NumeroArchivo' },
                // { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],
        }
    },

    mounted() {
        this.getData()  
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
                console.log('edit1-->',action)
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/common/consentimientos', {params}) //lista de tabla
                this.items = data.data
                this.totalItems = data.meta.total

                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        // updateItem({action, item}){
        //     if(action=='edit'){
        //         const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
        //         this.items.splice(index, 1, item)
        //     } else if(action=='delete'){
        //         // const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
        //         // this.items.splice(index, 1)
        //         this.getData()
        //     }else{
        //         this.getData()
        //     }
        // },
        updateItem({action, item}){
                console.log('param2s-->',action)
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.id == item.id)
                this.items.splice(foundIndex, 1)
                
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.id == item.id)
                this.items.splice(foundIndex, 1, item)
                console.log('hola'+foundIndex)
                
            }else{
                this.getData()
            }
        },
        generaReporte(item) {
            console.log(item)
            // window.open(`/common/consentimientos/pdf`);
            window.open(`/common/consentimientos/pdf/${item.id}`);
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
