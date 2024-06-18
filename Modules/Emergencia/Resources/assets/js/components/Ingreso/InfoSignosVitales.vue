<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="6">
                    Temp: {{ form.Temp }} °C<br>
                    Peso: {{ form.Peso }} kg.<br>
                    Talla: {{ form.Talla }} cm.<br>
                    Pulso: {{ form.Pulso }} <br>
                    PAB: {{ form.Pab }} cm<br>
                </v-col>
                <v-col cols="6">
                    PA: {{ form.Presion }}<br>
                    SatO2: {{ form.Sato2 }} %<br>
                    FC: {{ form.Fc }} l.p.m<br>
                    FR: {{ form.Fr }} r.p.m<br>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        preAdmision: { type: Object, default: () => {} }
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
                Pab: null,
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
