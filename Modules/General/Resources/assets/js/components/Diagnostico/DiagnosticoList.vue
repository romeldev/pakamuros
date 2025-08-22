<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('Diagnosticos', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>


        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" md="4" sm="5" lg="3">
                    <v-text-field dense outlined clearable
                        label="CIE10 | Descripción"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="3" lg="2">
                    <v-select dense outlined
                        label="Estado"
                        v-model="form.esActivo"
                        :items="itemsEstados"
                        item-text="text"
                        item-value="value"
                        hide-details="auto"
                        :error="form.errors.has('esActivo')"
                        :error-messages="form.errors.get('esActivo')"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="auto" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaInicioVigencia`]="{ item }" >
                            {{ item.FechaInicioVigencia? $moment(item.FechaInicioVigencia).format('DD/MM/YYYY'): null }}
                        </template>
                        <template v-slot:[`item.EsActivo`]="{ item }" >
                            <v-icon small color="success" v-if="item.EsActivo">mdi-check</v-icon>
                            <v-icon small color="error" v-else>mdi-cancel</v-icon>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('Diagnosticos', 'Consultar') || $canItem('Diagnosticos', 'Modificar') || $canItem('Diagnosticos', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Diagnosticos', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Diagnosticos', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Diagnosticos', 'Eliminar')">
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
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICOS',
            apiResource: '/general/diagnosticos',
            loading: false,

            headers: [
                { text: 'CIE10', value: 'CodigoCIE10', width: 80, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Habilitado', value: 'EsActivo', width: 120, align: 'center' },
                { text: 'Código SIS', value: 'CodigoSis', width: 120, align: 'center' },
                { text: 'Código HIS', value: 'CodigoHis', width: 120, align: 'center' },
                { text: 'F. Vigencia', value: 'FechaInicioVigencia', width: 120, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            itemsEstados: [
                { text: 'Todos', value: 'all' },
                { text: 'Activos', value: '1' },
                { text: 'Inactivos', value: '0' },
            ],
            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                esActivo: 'all',
                BuscarTexto: null,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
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
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdDiagnostico == item.IdDiagnostico)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>