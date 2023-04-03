<template>
    <v-card class="mt-3 pa-3 mx-auto" width="500" outlined  >

        <IframeConsultaSIS  show-open-btn ref="IframeConsultaSIS"/>

        <v-btn @click="clickPlay()" :loading="playing">play</v-btn>




        <v-text-field dense outlined
            :label="`Medico ${form.IdMedico||''}`"
            :value="form.Medico"
            hide-details="auto" :error="form.errors.has('IdMedico')"
            :error-messages="form.errors.get('IdMedico')"
            readonly
        >

            <template slot="append-outer">
                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
            </template>
        </v-text-field>
    </v-card>
</template>

<script>

export default {
    components: {
    },

    data() {
        return {
            form: new Form({
                IdMedico: null,
                Medico: null,
            }),



            playing: false,
        }
    },

    mounted() {
        Echo.private('auth').listen('.nuevo-triaje', (e) => {
            const data = e.payload
            this.$play();
            this.$toast('info', `Nuevo triaje registrado. Codigo: ${data.IdTriaje}`, {
                timeout: 5000,
            })
        })

        this.$nextTick( () => {
            this.$refs.IframeConsultaSIS.openForm()
        })
    },

    methods: {
        handleBuscadorMedico(medico){
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        async clickPlay(){
            this.$play()
            this.$toast('info', 'Nuevo triaje registrado', {
                timeout: 5000,
            })
        },

    },
}
</script>
