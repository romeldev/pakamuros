<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
            <!-- <v-btn @click="playAudio()" icon>
                <v-icon>mdi-play</v-icon>
            </v-btn>
            <v-btn @click="playSpeak('hola mundo')" icon>
                <v-icon>mdi-account-voice</v-icon>
            </v-btn> -->

        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field dense outlined clearable
                        type="date"
                        v-model="form.Fecha"
                        label="Fecha"
                        hide-details="auto"
                        @change="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="5" md="4">
                    <v-autocomplete dense outlined clearable
                        :items="especialidadesInterconsulta"
                        v-model="form.IdEspecialidad"
                        label="Servicio"
                        hide-details="auto"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.Fecha`]="{ item }" >
                            {{ item.Fecha | moment('DD/MM/YYYY HH:mm A')}}
                        </template>
                        <template v-slot:[`item.Especialista`]="{ item }" >
                            <div v-if="!!item.IdEspecialista">
                                {{ item.Especialista }}
                                <v-icon small @click="openSeleccionarEspecialista(item)">mdi-pencil</v-icon>
                            </div>
                            <v-btn v-else
                                color="amber darken-3"
                                @click="openSeleccionarEspecialista(item)"
                                icon
                                class="d-flex mx-auto"
                                title="Asignar Especialista"
                            >
                                <v-icon>mdi-account-plus</v-icon>
                            </v-btn>
                        </template>
                        
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn
                                color="info"
                                @click="onResponderSolicitud(item)"
                                icon
                                class="d-flex mx-auto"
                                title="Responder"
                            >
                                <v-icon>mdi-clipboard-edit-outline</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <SeleccionarEspecialista
            ref="AsignarEspecialista"
            @submited="handleSeleccionarEspecialista"
        />
    </v-card>
</template>

<script>
import { mapState }  from 'vuex'
import SeleccionarEspecialista from './SeleccionarEspecialista.vue'

export default {
    components: {
        SeleccionarEspecialista,
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTAS',
            loading: false,
            apiResource: '/common/interconsultas/solicitudes',

            headers: [
                { text: 'ID', value: 'IdInterconsulta', align: 'center' },
                { text: 'Fecha', value: 'Fecha', align: 'center' },
                { text: 'Solicitante', value: 'Servicio' },
                { text: 'Especialidad', value: 'Especialidad' },
                { text: 'Motivo', value: 'Motivo' },
                { text: 'Especialista', value: 'Especialista' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],


            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                // Fecha: this.$moment('2023-02-02').format('YYYY-MM-DD'),
                IdEspecialidad: null,
            }),

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
        }
    },

    created() {
        this.startSocket()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    mounted() {
        this.getData()
    },

    computed: {

        ...mapState({
            especialidades: state => state.repo.maestras.especialidades,
        }),

        especialidadesInterconsulta() {
            return this.especialidades.filter(especialidad => especialidad.MedicoNoMedico == 1)
        },
    },

    methods: {

        onResponderSolicitud(solicitud) {
            this.$emit('click:responder', solicitud)
        },

        openSeleccionarEspecialista(solicitud) {
            this.$refs.AsignarEspecialista.open(solicitud)
        },

        handleSeleccionarEspecialista(solicitud) {
            let item = this.items.find(i => i.IdInterconsulta === solicitud.IdInterconsulta)
            console.log("actualiza solicitud", item)
            item.IdEspecialista = solicitud.IdEspecialista
            item.Especialista = solicitud.Especialista
        },

        goAtencion(interconsulta) {
            // console.log('goAtencion', interconsulta)
            this.$router.push({
                name: 'emer.atencion.evolucion',
                params: {
                    id: interconsulta.IdAtencion
                },
                query: {
                    IdEvolucion: interconsulta.IdEvolucion,
                    accion: 'responseInterconsulta'
                }
            })
        },

        startSocket() {
            Echo.private("laboratorio").listen(".handle-interconsulta", (e) => {
                this.handleNewInterconsulta(e)
            })
        },

        finishSocket() {
            Echo.leave("laboratorio");
        },

        handleNewInterconsulta({interconsulta, mensaje}) {
            this.$toast('info', mensaje)
            this.playAudio()
            this.playSpeak(mensaje)
        },

        playAudio(){
            var path = '/media/sounds/piece-of-cake-611.mp3'
            var audio = new Audio(path)
            audio.play()
        },

        playSpeak(message) {
            console.log('speak', message)
            const synth = window.speechSynthesis
            const utterThis = new SpeechSynthesisUtterance(message)
            synth.speak(utterThis)
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                this.items.splice(index, 1)
            } else if(action=='edit'){
                this.items.splice(index, 1, item)
            }
        },

        goRespuesta(item) {
            localStorage.setItem('IdIterconsultaResponder', item.IdInterconsulta)
            if(item.IdTipoServicio==2) {
                this.$router.push({
                    name: 'emer.atencion.evolucion.interconsultas',
                    params: {
                        id: item.IdAtencion,
                        IdEvolucion: item.IdEvolucion
                    },
                })
            }else {
                this.$toast('warning', 'Tipo de servicio no soportado')
            }
        }
    }
}
</script>

<style>

</style>
