<template>
    <v-card flat tile>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field rounded dense
                        type="tel" outlined
                        label="Cuenta" clearable
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has('IdCuenta')"
                        :error-messages="form.errors.get('IdCuenta')"
                        append-icon="mdi-magnify"
                        @click:append="buscarAtencion()"
                        @keyup.enter="buscarAtencion()"
                        :loading="loadingAtencion"
                        :disabled="loadingAtencion"
                        autofocus class="elevation-2"
                    ></v-text-field>
                </v-col>
                <!-- <v-col cols="6" md="4">
                    <v-btn color="info" outlined rounded class="ml-2" @click="openBuscarPaciente()">
                        Paciente
                        <v-icon class="ml-2">mdi-magnify</v-icon>
                    </v-btn>
                </v-col> -->
            </v-row>
        </v-card-text>

        <BuscarPaciente ref="BuscarPaciente" @click:select="handleBuscarPaciente"/>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-file',
            title: 'CUENTA',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdCuenta: null,
            }),

            loadingAtencion: false,
            loadingAtencionPaciente: false,
        }
    },

    methods: {
        clearForm() {
            this.form.clear()
            this.form.reset()
        },

        async buscarAtencion() {

            this.$emit('onClear')
            try {
                this.loadingAtencion = true
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get(`/ce/triajes/buscar/atencion-cuenta`, {params})
                this.emitResults(data)
            } catch (error) {
                if( error.response.status == 404){
                    this.$toast('warning', 'La cuenta no existe', { position: 'toast-top-center' })
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.loadingAtencion = false
            }
        },

        async handleBuscarPaciente({item}) {
            this.$refs.BuscarPaciente.close()
            try {
                this.loadingAtencionPaciente = true
                const {data} = await this.form.get(`/ce/triajes/buscar/atencion-paciente/${item.IdPaciente}`)
                this.form.IdCuenta = data.atencion.IdCuenta
                this.emitResults(data)
            } catch (error) {
                if( error.response.status == 404){
                    this.$toast('warning', 'El paciente no existe', {position: 'toast-top-center'})
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.loadingAtencionPaciente = false
            }
        },

        emitResults(data){
            const {atencion, paciente, triaje } = data
            if(triaje && triaje.TriajeEdad) {
                this.$toast('warning', 'Ya se registro el triaje para esta cuenta')
                return
            }
            this.$emit('searched', data)
        },

        openBuscarPaciente() {
            this.$refs.BuscarPaciente.open()
        },
    }
}
</script>

<style scoped>

</style>
