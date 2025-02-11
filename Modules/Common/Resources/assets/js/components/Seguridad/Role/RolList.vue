<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small color="primary" class="ml-1"
                icon
                @click="clickCrud()"
                title="Nuevo rol"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>

        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar Rol"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="3" md="2" class="mt-n3">
                    <v-switch dense inset
                        class="custom-checkbox"
                        true-value="1"
                        false-value="0"
                        label="ACTIVO"
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @change="getData()"
                    ></v-switch>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="mt-2 elevation-2 rounded"
                    >
                    <template v-slot:[`item.Estado`]="{ item }" >
                        <v-icon v-if="item.Estado" color="green" small>mdi-check-bold</v-icon>
                        <v-icon v-if="!item.Estado" color="red" small>mdi-cancel</v-icon>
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
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" :disabled="item.IdRol===1 && $hasRol(1)==false">
                                        <v-list-item-title class="success--text" >
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="item.IdRol!==1">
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
            icon: 'mdi-tag-multiple',
            title: 'ROLES',
            loading: false,
            apiResource: '/common/seguridad/roles',

           form: new Form({
                BuscarPor: 'Nombre',
                BuscarTexto: null,
                Estado: '1'
            }),


            headers: [
                { text: 'ID', value: 'IdRol', align: 'center' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'Módulos', value: 'ModulosCount', align: 'center' },
                { text: 'Permisos', value: 'PermisosCount', align: 'center' },
                { text: 'Reportes', value: 'ReportesCount', align: 'center' },
                { text: "Estado", value: "Estado", align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            itemsPerPage: 10,
            pageCount: 0,
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdRol==item.IdRol)
                this.items.splice(index, 1, item)
            }else{
                this.getData()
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
                const { data } = await axios.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el listado')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
.custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>
