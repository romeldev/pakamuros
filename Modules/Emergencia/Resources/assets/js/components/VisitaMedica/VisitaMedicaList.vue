<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-btn icon small @click="getData()" class="ml-3">
                <v-icon small>mdi-reload</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn color="primary" x-small rounded
                @click="clickCrud('create', {IdAtencion: form.IdAtencion}, null)"
                v-if="showBtnNew"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <!-- Estancia Actual: {{ IdEstanciaActual }} <br>
            Estancia Select: {{ estancia.IdEstancia }} <br>
            Misma Estancia: {{ sameEstancia }} -->
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >

                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm')}}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >

                    <v-btn icon  small title="Ver" @click="clickCrud('show', item, index )">
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                    <v-btn icon  small title="Editar" @click="clickCrud('edit', item, index )" v-if="sameEstancia">
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn icon  small title="Eliminar" @click="clickCrud('delete', item, index )" v-if="sameEstancia">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>

                    <!-- <v-speed-dial
                        direction="left"
                        open-on-hover
                        v-model="item.fab"
                    >
                        <template v-slot:activator>
                            <v-btn
                                v-model="item.fab"
                                color="blue darken-2"
                                dark
                                fab
                                x-small
                                elevation-0
                            >
                            <v-icon v-if="item.fab">
                                mdi-close
                            </v-icon>
                            <v-icon v-else>
                                mdi-cog
                            </v-icon>
                            </v-btn>
                        </template>

                        <v-btn fab dark x-small color="info" title="Ver"
                            @click="clickCrud('show', item, index )"
                        >
                            <v-icon>mdi-eye</v-icon>
                        </v-btn>
                        <v-btn fab dark x-small color="green" title="Editar"
                            @click="clickCrud('edit', item, index )"
                            v-if="sameEstancia"
                        >
                            <v-icon>mdi-pencil</v-icon>
                        </v-btn>
                        <v-btn fab dark x-small color="red" title="Eliminar"
                            @click="clickCrud('delete', item, index )"
                            v-if="sameEstancia"
                        >
                            <v-icon>mdi-delete</v-icon>
                        </v-btn>
                    </v-speed-dial> -->

                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdServicioActual: { type: Number },
        IdMedicoActual: { type: Number },
        IdEstanciaActual: { type: Number },

        estancia: { type: Object, default: () => {} },
    },

    data() {
        return {
            icon: 'mdi-bed',
            title: 'VISITAS MEDICAS',
            loading: false,

            form: new Form({
                IdEstancia: null,
            }),

            headers: [
                { text: 'ID', value: 'IdVisitaMedica', align: 'center' },
                { text: 'Estancia', value: 'IdEstancia', align: 'center' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Medico', value: 'Medico' },
                { text: 'Servicio', value: 'Servicio' },
                { text: '', value: 'actions', width: 140, align: 'center' },
            ],

            items: [],

            meta: {},

            fab: null,
        }
    },

    computed: {
        sameEstancia() {
            return this.IdEstanciaActual == this.estancia.IdEstancia
        },

        showBtnNew() {
            return !!this.estancia.IdEstancia && this.sameEstancia
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdEstancia: this.estancia.IdEstancia,
                    IdServicio: this.estancia.IdServicio,
                    IdMedico: this.estancia.IdMedicoRecibe,
                }
            }
            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    IdEstancia: this.estancia.IdEstancia,
                }
                const {data} = await this.form.get('/emergencia/visitas-medicas', {params})
                this.items = data.data
                this.$emit('refresh:items', this.items)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdVisitaMedica==item.IdVisitaMedica)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdVisitaMedica==item.IdVisitaMedica)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        },
    }
}
</script>

<style>

</style>
