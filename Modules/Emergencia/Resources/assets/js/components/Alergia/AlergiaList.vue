<template>

    <div>

        <v-btn dark rounded x-small
            @click="open()"
            :color="paciente.TieneAlergias? 'orange': 'grey'"
        >
            <v-icon left small>{{icon}}</v-icon>
            ALERGIAS
            ({{ items.length }})
        </v-btn>

        <v-dialog v-model="dialog" width="600">
            <v-card outlined>
                <v-card-title class="d-flex py-2">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}

                    <v-switch inset dense class="ml-3"
                        v-model="TieneAlergias"
                        hide-details="auto"
                        @click.prevent="clickSwitch"
                        :loading="loadingTieneAlergias"
                    ></v-switch>

                    <v-spacer></v-spacer>

                    <v-btn x-small color="primary"
                        @click="clickCrud()"
                        v-if="paciente.TieneAlergias"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                    <v-btn icon @click="close()" class="ml-3">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>

                </v-card-title>

                <v-card-text class="px-0 py-0">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        fixed-header
                        height="286px"
                    >
                        <template v-slot:[`item.Fecha`]="{ item }" >
                            {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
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
                                        <v-list-item-title>Actualizar</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )">
                                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>

</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        paciente: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-allergy',
            title: 'PACIENTE - ALERGIAS',
            loading: false,
            dialog: false,

            form: new Form({

            }),

            headers: [
                { text: 'ID', value: 'IdAlergia' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Respuesta', value: 'Respuesta' },
                { text: '', value: 'actions', width: 100, align: 'right' },
            ],

            // items: [],

            meta: { },
            loadingMeta: false,

            meta: {},

            TieneAlergias: false,
            loadingTieneAlergias: false,
        }
    },

    watch: {
        'paciente.TieneAlergias': {
            handler: function (val) {
                this.TieneAlergias = val
            },
            immediate: true,
        }
    },

    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            items: state => state.emergencia.atencion.alergias,
        })
    },

    methods: {
        open() {
            this.dialog = true
        },

        close() {
            this.dialog = false
        },

        async clickSwitch(e) {
            const newStatus = !this.paciente.TieneAlergias
            try {
                this.loadingTieneAlergias = true
                const params = {
                    IdPaciente: this.paciente.IdPaciente,
                    TieneAlergias: newStatus,
                }
                const {data} = await axios.put('/emergencia/tiene-alergias', params)
                const res = data.data
                // console.log('res', res)
                this.$store.commit('emergencia/atencion/SET_PACIENTE_TIENE_ALERGIAS', res.TieneAlergias)

            } catch (error) {
                this.TieneAlergias = !newStatus
                console.error(error.message)
                this.$toast('error', 'No se pudo actualizar el estado')
            } finally {
                this.loadingTieneAlergias = false
            }
        },

        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdPaciente: this.paciente.IdPaciente,
                }
            }
            this.$emit('click:crud', { action, item, index })
        },

        async getData() {
            this.loading = true
            const alergias =  await this.$store.dispatch('emergencia/atencion/getAlergias')
            this.loading = false
            // try {
            //     this.loading = true
            //     const params = {
            //         IdPaciente: this.paciente.IdPaciente,
            //     }
            //     const {data} = await this.form.get('/emergencia/alergias', {params})

            //     console.log('data', data.data)
            //     this.items = data.data
            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.loading = false
            // }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAlergia==item.IdAlergia)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAlergia==item.IdAlergia)
                this.items.splice(index, 1)
            }else{
                this.items.unshift(item)
            }
        }
    }
}
</script>

<style>

</style>
