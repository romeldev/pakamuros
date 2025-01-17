<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}

            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary" @click="clickCrud('create')" v-if="!readMode">
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-pagination disable-sort
                hide-default-footer :loading="loading">
                <template v-slot:[`item.FechaApertura`]="{ item }">
                    {{ item.FechaApertura | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:[`item.FechaCierre`]="{ item }">
                    {{ item.FechaCierre | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:[`item.FechaRegistro`]="{ item }">
                    {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-btn-toggle rounded>
                        <v-btn small icon color="enfermeria" @click="openRegistro(item)" :loading="loading">
                            <v-icon>mdi-play </v-icon>
                        </v-btn>
                        <CDataActionsDial @click="clickCrud($event, item, index)" />
                    </v-btn-toggle>


                    <!-- <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
<v-list dense>
    <v-list-item @click="clickCrud('show', item, index)">
        <v-list-item-icon>
            <v-icon>mdi-eye</v-icon>
        </v-list-item-icon>
        <v-list-item-title>Ver</v-list-item-title>
    </v-list-item>
    <v-list-item @click="clickCrud('edit', item, index)" v-if="!readMode">
        <v-list-item-icon>
            <v-icon>mdi-pencil</v-icon>
        </v-list-item-icon>
        <v-list-item-title>Editar</v-list-item-title>
    </v-list-item>
    <v-list-item @click="clickCrud('delete', item, index)" v-if="!readMode">
        <v-list-item-icon>
            <v-icon color="error">mdi-delete</v-icon>
        </v-list-item-icon>
        <v-list-item-title>Eliminar</v-list-item-title>
    </v-list-item>
</v-list>
</v-menu> -->
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions } from "vuex";
export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdEmpleado: { type: Number },
        IdServicio: { type: Number },
        Secuencia: { type: Number },
    },

    data: () => ({
        icon: 'mdi-table',
        title: 'KARDEX',
        loading: false,
        apiResource: `/enfermeria/kardex`,

        headers: [
            { text: 'ID', value: 'IdKardex' },
            { text: 'Servicio', value: 'Servicio' },
            { text: 'Cama', value: 'Cama' },
            { text: 'Piso', value: 'Piso' },
            { text: 'Usuario', value: 'Empleado' },
            { text: 'Fecha Apertura', value: 'FechaApertura' },
            { text: 'Fecha Cierre', value: 'FechaCierre' },
            { text: 'Fecha Creación', value: 'FechaRegistro' },
            { text: '', value: 'actions', width: '6rem' },
        ],

        items: [],
        itemsLoaded: false,

        form: new Form({

        })
    }),

    computed: {
    },

    mounted() {
        this.getData()
    },

    methods: {
        ...mapActions({
            resetState: "enfermeria/kardex/resetState",
        }),
        clickCrud(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdAtencion: this.IdAtencion,
                    IdEmpleado: this.IdEmpleado,
                    IdServicio: this.IdServicio,
                    Secuencia: this.Secuencia,
                }
            }
            this.$emit('click:crud', { action, item, index })
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion
                }
                const { data } = await this.form.get(this.apiResource, { params })
                this.items = data.data
                this.itemsLoaded = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdKardex == item.IdKardex)
                this.items.splice(foundIndex, 1)
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdKardex == item.IdKardex)
                this.items.splice(foundIndex, 1, item)
            }
        },

        openRegistro(item) {
            this.resetState();
            this.loading = true;
            this.$router.push({ name: 'enfermeria.kardex.resumen', params: { id: item.IdKardex } })
        },
    }
}
</script>

<style></style>
