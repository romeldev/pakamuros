<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="6">
                    Temp: {{ Temp }} °C<br>
                    Peso: {{ Peso }} kg.<br>
                    Talla: {{ Talla }} cm.<br>
                    Pulso: {{ Pulso }} <br>
                </v-col>
                <v-col cols="6">
                    PA: {{ Presion }}<br>
                    SatO2: {{ Sato2 }} %<br>
                    FC: {{ Fc }} l.p.m<br>
                    FR: {{ Fr }} r.p.m<br>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        Temp: { type: String },
        Peso: { type: String },
        Talla: { type: String },
        Pulso: { type: String },
        Presion: { type: String },
        Sato2: { type: String },
        Fc: { type: String },
        Fr: { type: String },
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'SIGNOS VITALES',
            loading: false,

            form: new Form({
                Presion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
            }),
        }
    },

    computed: {
        _items() {
            return Object.keys(this.form.data()).map(prop => {
                return {
                    text: prop,
                    value: this.form[prop]
                }
            })
        }
    },

    methods: {
        async getData(IdTriaje) {
            try {
                this.form.reset()
                this.loading = true
                const {data} = await this.form.get(`/emergencia/signos-vitales/${IdTriaje}`)
                this.form.fill(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se puedo recuperar la informacion de los signos vitales')
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
