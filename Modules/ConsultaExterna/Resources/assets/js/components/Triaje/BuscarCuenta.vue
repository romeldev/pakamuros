<template>
    <v-card outlined>


        <v-card-text>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-text-field dense solo rounded
                        width="150px"
                        class="cuenta-input"
                        type="tel"
                        label="CUENTA"
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has('IdCuenta')"
                        :error-messages="form.errors.get('IdCuenta')"
                        append-icon="mdi-magnify"
                        @click:append="buscarAtencion(form.IdCuenta)"
                    ></v-text-field>

                    

                    <v-btn color="info" outlined rounded class="ml-2" @click="openBuscarPaciente()">
                        Paciente
                        <v-icon class="ml-2">mdi-magnify</v-icon>
                    </v-btn>

                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import InfoPaciente from './InfoPaciente.vue'

export default {
    components: {
        InfoPaciente,
    },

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

        }
    },

    methods: {
        async buscarAtencion(IdCuenta) {
            try {
                this.loadingAtencion = true

                const {data} = await this.form.get(`/ce/triajes/buscar/atencion?IdCuenta=${form.IdCuenta}`)

                const {atencion, paciente, triaje } = data

                if(atencion==null){
                    this.$toast('warning', 'La cuenta no existe')
                    return
                }else if(triaje) {
                    this.$toast('warning', 'Ya se registro el triaje para esta cuenta')
                    return
                }

                this.atencion = atencion
                this.paciente = paciente
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingAtencion = false
            }
            console.log('buscar atencion por cuenta', IdCuenta)
        },

        openBuscarPaciente() {
            console.log('abrir buscador de pacientes')
        },
    }
}
</script>

<style scoped>
    .cuenta-input >>> input {
        width: 100px;
        text-align: center
    }
</style>
