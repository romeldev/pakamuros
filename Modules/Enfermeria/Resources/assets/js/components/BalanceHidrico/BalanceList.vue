<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode && !tieneAlta"
                :disabled="!itemsLoaded"
            >
                <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="_sortedItems"
                disable-filtering
                disable-pagination
                disable-sort
                :loading="loading"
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
                            <v-list-item @click="generaHoja(item)" v-if="!readMode && item.FechaCierre">
                                <v-list-item-title class="primary--text">
                                        <v-icon small class="primary--text" left>mdi-file-eye</v-icon>
                                        Hoja de Balance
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
                            <v-list-item @click="confirmar(item)" v-if="!readMode && item.FechaCierre && item.IdBalanceHidrico== ultimoBalance.IdBalanceHidrico">
                                <v-list-item-title class="cyan--text">
                                        <v-icon small class="cyan--text" left>mdi-reload</v-icon>
                                        Reabrir Balance
                                    </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>

        <v-floating>
            <span>sdfsfsfsdfsf</span>
        </v-floating>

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
            apiResource: `/enfermeria/bHidrico`,

            headers: [
                { text: 'ID', value: 'IdBalanceHidrico', align: 'center' },
                { text: 'Usuario Apertura', value: 'UsuarioApertura' },
                { text: 'Usuario Cierre', value: 'UsuarioCierre' },
                { text: 'Fecha Apertura', value: 'FechaApertura', align: 'center' },
                { text: 'Fecha Cierre', value: 'FechaCierre', align: 'center' },
                { text: 'Estancia', value: 'Estancia', align: 'center' },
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

    computed:{
        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.FechaApertura) - new Date(a.FechaApertura))
        },

        ultimoBalance(){
            return this.items.filter(item => item.IdAtencion = this.IdAtencion).at(0) || {};
        },

        tieneAlta(){
            return this.Atencion.TieneAlta
        }
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud', {action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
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
                this.items.unshift(item)
                //this.items.push(item)
                //this.getData()
            }
        },

        confirmar(item){
            const message = `Está seguro de abrir balance ¿Desea continuar?`
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: message,
                    callback: () => {
                        this.abrirBalance(item);
                    },
                });
        },

        async abrirBalance(item){
            try {
                this.saving = true
                const { data } = await axios.post(`/enfermeria/bHidrico/${item.IdBalanceHidrico}/abrir`,)
                this.updateItem({
                    action: 'edit',
                    item: data.data,
                });
                this.$toast('success','Balance aperturado')
            } catch (error) {
                this.$toast("error", error.message);
            } finally{
                this.dialog = false
                this.saving = false
            }
        },

        generaHoja(item){
            const url = `${this.apiResource}/${item.IdBalanceHidrico}/hoja-balance`
            window.open(url, '_blank');
        }
    }
}
</script>

<style scoped>
</style>
