<template>
    <v-card>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-btn class="ml-1" small icon color="primary"
                @click="clickCrud('create')"
                v-if="!readMode"
                :disabled="!itemsLoaded"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
                class="elevation-1"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.UsuarioApertura`]="{ item }" >
                    {{ item.UsuarioApertura | capitalize }}
                </template>

                <template v-slot:[`item.UsuarioCierre`]="{ item }" >
                    {{ item.UsuarioCierre | capitalize }}
                </template>

                <template v-slot:[`item.actions`]="{ item}" >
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
                            <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('edit', item )" v-if="!readMode && !item.FechaCierre">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )" v-if="!readMode && !item.FechaCierre">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaHoja(item)" v-if="!readMode && item.FechaCierre">
                                <v-list-item-title class="purple--text">
                                    <v-icon small class="purple--text" left>mdi-file</v-icon>
                                    Hoja de Balance
                                </v-list-item-title>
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
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
    },

    data() {
        return {
            icon: 'mdi-scale-balance',
            title: 'Balance Hídrico',
            loading: false,
            apiResource: `/enfermeria/balance-hidrico`,

            headers: [
                { text: 'ID', value: 'IdBalanceHidrico', align: 'center' },
                //{ text: 'Upss', value: '' },
                { text: 'Estancia', value: 'Estancia' },
                { text: 'Usuario Apertura', value: 'UsuarioApertura' },
                { text: 'Usuario Cierre', value: 'UsuarioCierre' },
                { text: 'Fecha Apertura', value: 'FechaApertura', align: 'center' },
                { text: 'Fecha Cierre', value: 'FechaCierre', align: 'center' },,
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsLoaded: false,

            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud', {action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.itemsLoaded = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdBalanceHidrico==item.IdBalanceHidrico)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdBalanceHidrico==item)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
                //this.getData()
            }
        },

        generaHoja(item){
            const url = `/enfermeria/balance-hidrico/${item.IdBalanceHidrico}/hoja-balance`
            window.open(url, '_blank');
        }
    }
}
</script>

<style scoped>
</style>
