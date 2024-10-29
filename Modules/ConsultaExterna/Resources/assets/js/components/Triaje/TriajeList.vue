<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>

            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="this.$canItem('AtencionesTriaje', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row dense>
                    <!-- Buscar -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            type="search" clearable
                            label="Buscar filtro"
                            v-model="form.BuscarTexto"
                            hide-details="auto"
                            :error="form.errors.has('BuscarTexto')"
                            :error-messages="form.errors.get('BuscarTexto')"
                            @search="getData()"
                            class="input-prepend"
                        >
                            <template #prepend>
                                <div style="width: 150px;">
                                    <v-select dense outlined
                                        :items="filtros"
                                        label="Filtro"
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
                    <v-col cols="10" sm="4" md="4">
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
                    </v-col>
                    <!-- <v-btn icon @click="getData()" title="Buscar" class="ml-3">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn> -->
                    <v-col cols="2" sm="2" md="2">
                        <v-btn fab small class="primary right" @click="getData()">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="mb-2">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            :loading="loading"
                            class="elevation-2 rounded"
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
                                        <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('AtencionesTriaje', 'Consultar')">
                                            <v-list-item-title>
                                                <v-icon small left>mdi-eye</v-icon>
                                                Ver
                                            </v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('AtencionesTriaje', 'Modificar')">
                                            <v-list-item-title class="success--text">
                                                <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                Editar
                                            </v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('AtencionesTriaje', 'Eliminar')">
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
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="7"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>

            </v-card-text>
        <!-- <v-card-actions>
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
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'TRIAJES - CE',

            loading: false,

            form: new Form({
                IdCuenta: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                Fecha: null,
                // Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'N° Cuenta', value: 'IdCuenta', align: 'center' },
                { text: 'Fecha', value: 'TriajeFecha', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria', align: 'center' },
                { text: 'N° Archivo', value: 'NumeroArchivo', align: 'center' },
                { text: 'Paciente', value: 'NombrePaciente' },
                { text: 'Consultorio', value: 'ServicioIngreso' },
                { text: 'Tipo Financiamiento', value: 'FuenteFinanciamiento', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            pageOptions: [ 10, 25, 50, 100 ],

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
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
                const {data} = await this.form.get('/ce/triajes', {params})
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

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
                // this.items.splice(index, 1)
                this.getData()
            }else{
                this.getData()
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
