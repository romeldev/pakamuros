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

                <v-btn class="ml-1" icon small @click="openSignoVitalForm()" title="NUEVA TOMA">
                    <v-icon color="primary">mdi-plus</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-filtering
                    disable-sort
                    :loading="loading"
                    class="elevation-2 rounded"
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
        <SignoVitalForm ref="SignoVitalForm" @submited="handleSignoVitalForm" />
    </v-dialog>
</template>

<script>
import SignoVitalForm from '@moduleEnfermeria/components/SignoVital/SignoVitalForm.vue'
import { mapState } from 'vuex';

export default {
    components: {
        SignoVitalForm,
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'ENFERMERÍA - SIGNOS VITALES',
            dialog: false,
            loading: false,
            form: new Form({

            }),

            items: [],

            headers: [
                { text: '', value: 'actions', align: 'center', width: '30' },
                //{ text: 'ID', value: 'IdSignoVital' },
                { text: 'Fecha', value: 'Fecha', align: 'center', width: '100' },
                { text: 'Temp', value: 'Temp', align: 'center', width: '60' },
                { text: 'Presión', value: 'Presion', align: 'center' },
                { text: 'Pulso', value: 'Pulso', align: 'center' },
                { text: 'Fc', value: 'Fc', align: 'center' },
                { text: 'Fr', value: 'Fr', align: 'center' },
                { text: 'Sat O2', value: 'Sato2', align: 'center' },
                { text: 'Peso', value: 'Peso', align: 'center' },
                { text: 'Talla', value: 'Talla', align: 'center' },
                { text: 'Pab', value: 'Pab', align: 'center' },
                { text: 'Consultorio', value: 'Servicio' },
                { text: 'Usuario', value: 'Usuario' },
            ],

        }
    },

    computed: {
        ...mapState({
            atencion: state => state.emergencia.atencion.atencion,
            paciente: state => state.emergencia.atencion.paciente,
        })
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

            this.$refs.SignoVitalForm.open({
                action: action,
                item: item,
                index: null,
                ingreso: ingreso,
            })
        },

        handleSignoVitalForm({action, item}) {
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
