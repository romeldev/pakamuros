<template>
  <v-card width="500" outlined class="mx-auto">
    <v-card-title>
        {{ title }}
        <v-spacer />
        <v-btn @click="loadVoices()" icon>
            <v-icon>mdi-reload</v-icon>
        </v-btn>
        <v-btn @click="speak('hola mundo')" icon>
            <v-icon>mdi-account-voice</v-icon>
        </v-btn>
    </v-card-title>

    <v-card-text>
        <v-row>
            <!-- voice -->
            <v-col cols="12">
                <v-select dense
                    :items="voiceOptions"
                    label="Voces"
                    v-model="form.voice"
                    hide-details="auto"
                    :error="form.errors.has('voice')"
                    :error-messages="form.errors.get('voice')"
                ></v-select>
            </v-col>

            <!-- message -->
            <v-col cols="12">
                <v-textarea dense rows="3"
                    label="Message"
                    v-model="form.message"
                    hide-details="auto"
                    :error="form.errors.has('message')"
                    :error-messages="form.errors.get('message')"
                ></v-textarea>
            </v-col>
        </v-row>
    </v-card-text>
    <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" @click="onPlayForm()">
            Play
        </v-btn>
    </v-card-actions>
  </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'SPEAKER',
            form: new Form({
                voice: null,
                message: 'Este es un texto de prueba.',
            }),

            voices: [],
            voiceOptions: [],

            synth: window.speechSynthesis,

            loadedVoices: false,
        }
    },

    mounted() {
        // in Google Chrome the voices are not ready on page load
        // if ('onvoiceschanged' in this.synth) {
        // if ('onvoiceschanged' in this.synth) {
        //     this.onvoiceschanged = this.loadVoices()
        // } else {
        //     console.log('cargar voces inicialmente')
        //     this.loadVoices();
        // }

        this.loadVoices()
    },

    methods: {
        onPlayForm() {
            this.speak(this.form.message, this.form.voice)
        },

        speak(message, voice) {
            console.log(voice)
            let utterThis = new SpeechSynthesisUtterance(message)
            utterThis.voice = voice
            this.synth.speak(utterThis,  {lang: 'es-ES'})
        },

        loadVoices() {
            this.voices = this.synth.getVoices();
            for (let i = 0; i < this.voices.length; i++) {
                const text = `${i} - ${this.voices[i].name} (${this.voices[i].lang})`;
                this.voiceOptions.push({
                    value: text,
                    text: text,
                })
            }

            this.loadedVoices = true
        },
    }
}
</script>

<style>

</style>