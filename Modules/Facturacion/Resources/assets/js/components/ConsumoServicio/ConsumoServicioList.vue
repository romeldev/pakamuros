<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn x-small color="primary"
                rounded
                @click="clickCrud('create', null, null)"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text>

            <v-row class="mt-1 mb-3">
                <!-- IdCuenta -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        label="Cuenta"
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has('IdCuenta')"
                        :error-messages="form.errors.get('IdCuenta')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- NroHistoria -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="Historia"
                        v-model="form.NroHistoria"
                        hide-details="auto"
                        :error="form.errors.has('NroHistoria')"
                        :error-messages="form.errors.get('NroHistoria')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- IdOrden -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        label="Orden"
                        v-model="form.IdOrden"
                        hide-details="auto"
                        :error="form.errors.has('IdOrden')"
                        :error-messages="form.errors.get('IdOrden')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- FechaInicio -->
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        type="date"
                        label="Desde"
                        v-model="form.FechaInicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-messages="form.errors.get('FechaInicio')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- FechaFin -->
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        type="date"
                        label="Hasta"
                        v-model="form.FechaFin"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-messages="form.errors.get('FechaFin')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaCreacion`]="{ item }" >
                    {{ item.FechaCreacion | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaDespacho`]="{ item }" >
                    {{ item.FechaDespacho | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.actions`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item )">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )">
                                <v-list-item-title class="error--text">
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
            icon: 'mdi-cube-outline',
            title: 'CONSUMOS EN EL SERVICIOS',
            apiResource: '/facturacion/ordenes-servicio',
            loading: false,

            form: new Form({
                IdCuenta: null,
                NroHistoria: null,
                IdOrden: null,
                FechaInicio: null,
                FechaFin: null,
                IdPuntoCarga: 1,
            }),

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
                { text: 'N° Orden', value: 'IdOrden' },
                { text: 'F.Creacion', value: 'FechaCreacion' },
                { text: 'N° Cuenta', value: 'IdCuentaAtencion' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Estado Orden', value: 'EstadoFacturacion' },
                { text: 'F. Despacho', value: 'FechaDespacho' },
                // { text: 'IdPaciente', value: 'IdPaciente' },
                // { text: 'Usuario', value: 'IdUsuario' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            this.$emit('click:crud', { action, item})
        },

        updateItem({action, item }){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            }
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
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
