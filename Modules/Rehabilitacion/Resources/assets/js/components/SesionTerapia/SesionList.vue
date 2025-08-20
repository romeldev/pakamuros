<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            {{ title }} 
            <!-- - {{ IdAtencion }} {{ this.esCuenta }} -->

            <v-spacer></v-spacer>

            <v-btn rounded class="ml-1" x-small color="primary"
                @click="clickTriajeCrud('create')"
                v-if="!esCuenta"
            >
                <v-icon small>mdi-plus</v-icon>Triaje
            </v-btn>
        </v-card-subtitle>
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
                <template v-slot:[`item.index`]="{ index }" >
                    {{ items.length - index }}
                </template>
                <!-- <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template> -->
                <template v-slot:[`item.FechaEjecucion`]="{ item }" >
                    {{ item.FechaEjecucion | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    <v-chip x-small :color="item.EstadoItem.color" outlined>{{item.EstadoItem.text}}</v-chip>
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
                        <!-- CUANDO esCuenta (cuentaactual y de sesion son iguales) pasar a itematencion props de solo lectura-->
                        <v-list dense>
                            <v-list-item @click="clickCrud( esHoy(item.Fecha)?'edit':'show', item)" v-if="item.Estado!=0">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Atención
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickTriajeCrud(esHoy(item.Fecha)?'edit':'show', item)">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-stethoscope</v-icon>
                                    Triaje
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="onDelete(item)" v-if="esHoy(item.Fecha) && (IdAtencion == item.IdCuenta)">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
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
        readMode: { type: Boolean, default: false },
        IdOrdenTerapia: { type: Number },
        IdAtencion: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean },
        loadedOrder: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-gymnastics',
            title: 'SESIONES',
            apiResource: `/externa/atenciones-terapias`,

            headers: [
                // { text: 'N°', value: 'index' },
                { text: 'ID', value: 'IdSesion', align: 'center' },
                // { text: 'F.Registro', value: 'Fecha' },
                { text: 'Fecha', value: 'FechaEjecucion', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta' },
                { text: 'Responable', value: 'Empleado' },
                { text: 'Estado', value: 'EstadoItem', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center', width: 80 },
            ],

            // items: [],
            // loading: false,
        }
    },
    computed: {
        esCuenta() {
            return this.items.some(
                sesion => sesion.IdCuenta === this.IdAtencion
            );
        }
    },

    methods: {
        esHoy(fecha) {
            const diff = this.$moment().diff(this.$moment(fecha), 'days')
            return diff==0
        },

        clickTriajeCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = {
                    IdOrdenTerapia: this.IdOrdenTerapia,
                }
            }
            this.$emit('click:triaje-crud', {action, item, index})
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        updateItem({action, item, index}){
            // console.log('updateItem', {action, item, index})
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSesion == item.IdSesion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSesion == item.IdSesion)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async onDelete(item) {
            if( !confirm(`Desea eliminar la sesion con codigo: ${item.IdSesion}?`)) return
            try {
                const { data } = await axios.delete(`/rehabilitacion/sesiones-terapias/${item.IdSesion}`)
                this.$toast('success', 'Sesion eliminada!')
                this.updateItem({action: 'delete', item})
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
    }
}
</script>

<style>

</style>
