<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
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
                disable-sort
                :loading="loading"
            >
                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro? $moment(item.FechaRegistro).format('DD/MM/YYYY HH:mm'): '' }}
                </template>
                <template v-slot:[`item.DIUR`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'DIUR')?.Valor }}
                </template>
                <template v-slot:[`item.DEP`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'DEP')?.Valor }}
                </template>
                <template v-slot:[`item.VOM`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'VOM')?.Valor }}
                </template>
                <template v-slot:[`item.ASP`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'ASP')?.Valor }}
                </template>
                <template v-slot:[`item.DRE01`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'DRE01')?.Valor }}
                </template>
                <template v-slot:[`item.OE01`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'OE01')?.Valor }}
                </template>
                <template v-slot:[`item.OE02`]="{ item }" >
                    {{ item.Detalles.find(x => x.Codigo == 'OE02')?.Valor }}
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
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                        Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)" v-if="!readMode">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)" v-if="!readMode">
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
        IdAtencion: { type: Number },
        IdEstancia: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-water-minus',
            title: 'EGRESOS EN 24 HORAS',
            loading: false,
            apiResource: `/obstetricia/egresos24`,

            headers: [
                { text: 'ID', value: 'IdEgreso', align: 'center' },
                { text: 'Fecha', value: 'FechaRegistro', align: 'center' },
                { text: 'Diuresis', value: 'DIUR', align: 'center' },
                { text: 'Deposición', value: 'DEP', align: 'center' },
                { text: 'Vómito', value: 'VOM', align: 'center' },
                { text: 'Aspiración', value: 'ASP', align: 'center' },
                { text: 'Drenaje', value: 'DRE01', align: 'center' },
                { text: 'Otros #1', value: 'OE01', align: 'center' },
                { text: 'Otros #2', value: 'OE02', align: 'center' },
                { text: 'Consultorio', value: 'Servicio', align: 'center' },
                { text: 'Responsable', value: 'Responsable', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsLoaded: false,
        }
    },

    mounted() {
     
    },

    computed: {
        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.FechaRegistro) - new Date(a.FechaRegistro));
        },

        tieneAlta(){
            return this.Atencion.TieneAlta
        }
    },

    methods: {
        clickCrud(action='create', item=null){
            if(action=='create') {
                item = {
                    IdAtencion: this.IdAtencion,
                    IdEstancia: this.IdEstancia,
                }
            }

            this.$emit('click:crud', {action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data
                this.itemsLoaded = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdEgreso  == item.IdEgreso)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdEgreso  == item.IdEgreso)
                this.items.splice(foundIndex, 1, item)
            }
        },
    },
    watch: {
        IdAtencion(newVal) {
            if (newVal) {
                this.getData();
            }
        },
    },
}
</script>

<style>

</style>
