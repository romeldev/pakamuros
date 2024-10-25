<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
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

                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="especialidadesInterconsulta"
                        v-model="form.IdEspecialidad"
                        label="Servicio"
                        hide-details="auto"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="10" sm="4">
                    <v-text-field dense outlined clearable
                        type="date"
                        v-model="form.Fecha"
                        label="Fecha"
                        hide-details="auto"
                        @change="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaSolicitud`]="{ item }" >
                            {{ item.FechaSolicitud | moment('DD/MM/YYYY HH:mm A')}}
                        </template>
                        <template v-slot:[`item.EstadoItem`]="{ item }" >
                            <v-chip x-small dark outlined
                                :color="item.EstadoItem.color"
                            >{{item.EstadoItem.text}}</v-chip>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn @click="goRespuesta(item)" x-small rounded class="info">
                                Responder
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
        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>
import {mapState}  from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-folder-arrow-left-outline',
            title: 'Solicitudes',
            loading: false,
            apiResource: '/common/interconsultas/solicitudes',

            headers: [
                { text: 'ID', value: 'IdInterconsulta' },
                { text: 'Fecha', value: 'FechaSolicitud' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'M.Solicitante', value: 'MedicoSolicitante' },
                { text: 'Especialidad Solicitada', value: 'EspecialidadSolicitada' },
                { text: 'Motivo', value: 'MotivoInterconsulta' },
                { text: 'Estado', value: 'EstadoItem' },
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
