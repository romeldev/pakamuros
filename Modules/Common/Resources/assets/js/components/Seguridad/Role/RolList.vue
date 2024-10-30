<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud()"
                title="Nuevo rol"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>

            <div style="width: 300px;">
                <v-text-field dense outlined rounded
                    type="search"
                    placeholder="Buscar"
                    v-model="form.BuscarTexto"
                    hide-details="auto"
                    :error="form.errors.has('BuscarTexto')"
                    :error-messages="form.errors.get('BuscarTexto')"
                    @search="getData()"
                ></v-text-field>
            </div>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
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
                        <v-list>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)" :disabled="item.IdRol===1 && $hasRol(1)==false">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)" v-if="item.IdRol!==1">
                                <v-list-item-title>
                                    <v-icon left>mdi-delete</v-icon>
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
            icon: 'mdi-tag-multiple',
            title: 'ROLES',
            loading: false,
            apiResource: '/common/seguridad/roles',

           form: new Form({
                BuscarPor: 'Nombre',
                BuscarTexto: null,
            }),


            headers: [
                { text: 'ID', value: 'IdRol' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'Modulos', value: 'ModulosCount', align: 'center' },
                { text: 'Permisos', value: 'PermisosCount', align: 'center' },
                { text: 'Reportes', value: 'ReportesCount', align: 'center' },
                { text: "Estado", value: "Estado" },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            page: 1,
            itemsPerPage: 25,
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

<style>

</style>
