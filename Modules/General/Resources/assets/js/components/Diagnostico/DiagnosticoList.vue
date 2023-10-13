<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud()"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <v-text-field dense rounded outlined
                placeholder="Buscar..."
                v-model="form.BuscarTexto"
                hide-details="auto"
                @keyup.enter="getData()"
            ></v-text-field>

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
                <template v-slot:[`item.FechaSolicitud`]="{ item }" >
                    {{ item.FechaSolicitud | moment('DD/MM/YYYY HH:mm A')}}
                </template>
                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    <v-chip x-small dark outlined
                        :color="item.EstadoItem.color"
                    >{{item.EstadoItem.text}}</v-chip>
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
                        <v-list>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )">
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
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICOS',
            apiResource: '/general/diagnosticos',
            loading: false,

            headers: [
                { text: 'CIE10', value: 'CodigoCIE10' },
                { text: 'DESCRIPCION', value: 'Descripcion' },
                { text: 'HABILITADO', value: 'EspecialidadSolicitada' },
                { text: 'F.VIGENCIA', value: 'MotivoInterconsulta' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],


            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'CodigoDescripcion',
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
                const foundIndex = this.items.findIndex(item => item.IdInterconsulta == item.IdInterconsulta)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(item => item.IdInterconsulta == item.IdInterconsulta)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style scoped>
    @keyframes heartbeat {
        0% {
            transform: scale(1);
            /* background-color: red; */
        }
        50% {
            transform: scale(1.1);
            /* background-color: yellow; */
        }
        100% {
            transform: scale(1);
            /* background-color: blue; */
        }
    }

    .heartbeat-chip {
        animation: heartbeat 1s infinite;
    }
</style>
