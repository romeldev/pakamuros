<template>
    <v-dialog
        v-model="dialog"
        scrollable width="980"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}

                <v-btn class="enfermeria ml-3" rounded x-small @click="openSignoVitalForm()">
                    <v-icon left>mdi-plus</v-icon>
                    Nuevo
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-filtering
                    disable-sort
                    :loading="loading"
                >
                    <template v-slot:[`item.Fecha`]="{ item }" >
                        {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                    </template>

                    <template v-slot:[`item.actions`]="{item, index}" >
                        <v-btn icon @click="$emit('select', item)" v-if="index==0? true: (item.IdEvolucion==null)">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>

                        <!-- <v-chip small v-if="item.IdEvolucion!=null" class="info">
                            {{ item.IdEvolucion }}
                        </v-chip>
                        <v-chip small v-else @click="$emit('select', item)">
                            <v-icon small>mdi-cursor-pointer</v-icon>
                        </v-chip> -->
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
        <FuncionBiologicaForm ref="FuncionBiologicaForm" @submited="handleFuncionBiologicaForm" />
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
import FuncionBiologicaForm from './FuncionBiologicaForm.vue';
import { head } from 'lodash';

export default {
    components: {
        FuncionBiologicaForm,
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'FUNCIONES BIOLÓGICAS',
            dialog: false,
            loading: false,
            form: new Form({

            }),

            items: [],

            /*headers: [
                { text: '', value: 'actions', align: 'center' },
                //{ text: 'ID', value: 'IdSignoVital' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Temp', value: 'Temp' },
                { text: 'Presion', value: 'Presion' },
                { text: 'Pulso', value: 'Pulso' },
                { text: 'Fc', value: 'Fc' },
                { text: 'Fr', value: 'Fr' },
                { text: 'Sato2', value: 'Sato2' },
                { text: 'Peso', value: 'Peso' },
                { text: 'Talla', value: 'Talla' },
                { text: 'Pab', value: 'Pab' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Usuario', value: 'Usuario' },
            ],*/

        }
    },

    mounted(){
        //console.log('fn:::'+JSON.stringify(this.headers))
        
    },

    computed: {
        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            paciente: state => state.emergencia.atencion.paciente,
            funcionesBiologicas: state => state.repo.maestras.funcionesBiologicas,
        }),

        headers(){
            return this.funcionesBiologicas.map(e =>({
                text: e.Descripcion,
                value: e.Id
            })
        )},
    },

    methods: {

        openSignoVitalForm(action='create', item=null){
            const ingreso = {
                Edad: this.atencion.Edad,
                IdTipoEdad: this.atencion.IdTipoEdad,
                IdTipoSexo: this.paciente.IdTipoSexo,
            }

            if(action=='create'){
                const tomaAnterior = this.items[0]
                item = {
                    IdAtencion: this.atencion.IdAtencion,
                    Peso: tomaAnterior? tomaAnterior.Peso: null,
                    Talla: tomaAnterior? tomaAnterior.Talla: null,
                    Sato2: tomaAnterior? tomaAnterior.Sato2: null,
                }
            }

            this.$refs.FuncionBiologicaForm.open({
                action: action,
                item: item,
                index: null,
                ingreso: ingreso,
            })
        },

        handleFuncionBiologicaForm({action, item}) {
            if(action=='create') {
                this.items.unshift(item)
            }
        },

        open(IdAtencion){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.getData(IdAtencion)
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.items = []
            this.dialog = false
        },

        async getData(IdAtencion) {
            if(!IdAtencion) return
            try {
                this.loading = true
                const params = {
                    IdAtencion: IdAtencion
                }
                const {data} = await this.form.get(`/enfermeria/signos-vitales`, {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
