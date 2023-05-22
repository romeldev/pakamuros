<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}

                    <v-btn icon @click="onSearch()" title="Buscar" class="ml-3">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>

                    <v-spacer></v-spacer>
                    <v-btn color="primary"
                        small rounded
                        @click="clickCrud()"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- IdCuenta -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Cuenta"
                                v-model="form.IdCuenta"
                                hide-details="auto"
                                :error="form.errors.has('IdCuenta')"
                                :error-messages="form.errors.get('IdCuenta')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- NroHistoria -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Historia"
                                v-model="form.NroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoria')"
                                :error-messages="form.errors.get('NroHistoria')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- ApellidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Paciente"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombres')"
                                :error-messages="form.errors.get('ApellidosNombres')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('Fecha')"
                                @keyup.enter="onSearch()"
                            ></v-text-field>
                        </v-col>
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
                :loading="loading"
                :options.sync="options"
                :footer-props="{
                    'items-per-page-options': pageOptions
                }"
                :server-items-length="totalItems"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.TriajeFecha`]="{ item }" >
                    {{ item.TriajeFecha | moment('DD/MM/YYYY H:mm')}}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-heart-pulse',

            title: 'CE - TRIAJE',

            loading: false,

            form: new Form({
                IdCuenta: null,
                NroDocumento: null,
                NroHistoria: null,
                ApellidosNombres: null,
                // Fecha: this.$moment('2023-01-11').format('YYYY-MM-DD'),
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'TriajeFecha' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Paciente', value: 'NombrePaciente' },
                { text: 'Servicio', value: 'ServicioIngreso' },
                // { text: 'Responsable', value: 'Empleado' },
                { text: 'Atencion', value: 'IdAtencion' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            options: {
                page: 1,
                itemsPerPage: 10,
            },

            totalItems: 0,

            pageOptions: [ 10, 25, 50, 100 ],

        }
    },

    watch: {
        options: {
            deep: true,
            handler (data, dataOld) {
                if( data.page != dataOld.page.page){
                    this.getData()
                }
            },
        },
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        onSearch() {
            if(this.options.page==1){
                this.getData()
            }else{
                this.options.page = 1 //busca en automatico
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/ce/triajes', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            // console.log({action, item, index})
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
                console.log('updated', action, item, index)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.Id==item.Id)
                // this.items.splice(index, 1)
                // this.getData()
                this.onSearch()
            }else{
                // this.items.push(item)
                // this.getData()
                this.onSearch()
            }
        },
    }
}
</script>

<style>

</style>
