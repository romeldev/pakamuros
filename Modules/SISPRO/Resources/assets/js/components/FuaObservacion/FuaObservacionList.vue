<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn x-small color="primary" class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('FuaObservaciones', 'Agregar')"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
            <v-spacer></v-spacer>

            <v-btn icon small @click="$emit('click:close', items)">
                <v-icon>mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('FuaObservaciones', 'Consultar') || $canItem('FuaObservaciones', 'Modificar') || $canItem('FuaObservaciones', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('FuaObservaciones', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('FuaObservaciones', 'Modificar')">
                                <v-list-item-title>Actualizar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('FuaObservaciones', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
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
    props: {
        IdFua: { type: Number},
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'FUA - OBSERVACIONES',
            apiResource: '/sis/fuas-observaciones',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdObservacion', width: 80 },
                // { text: 'TIPO', value: 'Tipo', width: 80 },
                { text: 'FECHA', value: 'Fecha', width: 150 },
                { text: 'DESCRIPCIÓN', value: 'Descripcion' },
                { text: 'USUARIO', value: 'Usuario', width: 200 },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: {
                tiposFinanciamiento: [],
            },
            loadedMeta: false,
            loadingMeta: false,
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
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                    IdFua: this.IdFua,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos')
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdObservacion == item.IdObservacion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdObservacion == item.IdObservacion)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style scoped>

</style>
