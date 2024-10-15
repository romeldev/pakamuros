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

                    <v-btn small icon color="enfermeria" @click="openRegistro(item)">
                        <v-icon>mdi-play </v-icon>
                    </v-btn>

                    <v-menu offset-y>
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
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState, mapActions } from "vuex";
export default {
    props: {
        readMode: { type: Boolean, default: false },
    },

    data: () => ({
        icon: 'mdi-pill',
        title: 'KARDEX - SEGUIMIENTOS',
        loading: false,
        apiResource: `/enfermeria/kardex`,

        headers: [
            { text: 'ID', value: 'IdSeguimiento' },
            { text: 'F.Apertura', value: 'FechaApertura' },
            { text: 'F.Cierre', value: 'FechaCierre' },
            { text: 'Dieta', value: 'Dieta' },
            { text: 'Usuario', value: 'Empleado' },
            { text: 'F.Registro', value: 'FechaRegistro' },
            { text: '', value: 'actions', width: '6rem' },
        ],

        itemsLoaded: false,

        form: new Form({

        })
    }),

    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form || {}
        }),
        items() {
            return this.data.Seguimientos || []
        }
    },

    mounted() {
    },

    methods: {
        clickCrud(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdKardex: this.data.IdKardex
                }
            }
            this.$emit('click:crud', { action, item, index })
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = { IdKardex: this.data.IdKardex }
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
            this.$router.push({ name: 'enfermeria.kardex.seguimiento.soluciones', params: { id: this.data.IdKardex, idSeguimiento: item.IdSeguimiento } })
        },
    }
}
</script>

<style></style>
