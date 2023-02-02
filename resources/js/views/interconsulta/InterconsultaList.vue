<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn @click="playAudio()" icon>
                <v-icon>mdi-play</v-icon>
            </v-btn>
            <v-btn @click="playSpeak('hola mundo')" icon>
                <v-icon>mdi-account-voice</v-icon>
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
            >
                <template v-slot:[`item.FechaS`]="{ item }" >
                    {{ item.FechaS | moment('DD/MM/YYYY HH:mm A')}}
                </template>
                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    <v-chip small dark
                        :color="item.EstadoItem.color"
                        v-html="item.EstadoItem.text"
                    ></v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="$emit('click:open-respuesta', {interconsulta: item})" x-small rounded class="info">
                        Responder
                    </v-btn>
                    <v-btn @click="$emit('click:open-atencion', {interconsulta: item})" x-small rounded class="success">
                        Atencion
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>


export default {
    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTAS',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdInterconsulta' },
                { text: 'Fecha Solicitud', value: 'FechaS' },
                { text: 'Especialidad Solicitante', value: 'EspecialidadS' },
                { text: 'Medico Solicitante', value: 'MedicoS' },
                { text: 'Especialidad Interconsulta', value: 'EspecialidadR' },
                { text: 'Motivo', value: 'InterconsultaMotivo' },
                { text: 'Estado', value: 'EstadoItem' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            loveDialog: false,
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

    methods: {
        startSocket() {
            Echo.private("laboratorio").listen(".nueva-solicitud-interconsulta", (e) => {
                console.log('data', e)
                this.handleNewInterconsulta(e)
            })
        },

        finishSocket() {
            Echo.leave("laboratorio");
        },

        handleNewInterconsulta({interconsulta, mensaje}) {
            this.$toast('info', mensaje)
            // this.playAudio()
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

        async getData() {
            try {
                this.loading = true
                const params = {}
                const {data} = await axios.get('/solicitudes-interconsulta', {params})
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
    }
}
</script>

<style>

</style>
