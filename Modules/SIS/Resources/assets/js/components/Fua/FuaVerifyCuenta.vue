<template>
    <v-dialog v-model="dialog" width="360" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                            :error="form.errors.has('IdCuenta')"
                            :error-messages="form.errors.get('IdCuenta')"
                            @keyup.enter="onVerify()"
                            :disabled="loading"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn color="info" dark block
                    @click="onVerify()"
                    :loading="loading"
                >Buscar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'FUA - CUENTA',
            dialog: false,
            loading: false,
            apiResource: '/sis/fua-atencion/verify/cuenta',

            form: new Form({
                IdCuenta: null,
            }),

            fuaAtencion: null,
        }
    },

    methods: {
        open() {
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.fuaAtencion = null
            this.dialog = false
        },

        async onVerify() {
            try {
                this.loading = true
                const params = {...this.form.data() }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                data.data.FechaNacimiento = this.$moment(data.data.FechaNacimiento).format('YYYY-MM-DD')
                data.data.FechaAtencion = this.$moment(data.data.FechaAtencion).format('YYYY-MM-DDTHH:mm')
                this.fuaAtencion = data.data
                this.$emit('verified', this.fuaAtencion)
                this.close()
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la atencion')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
