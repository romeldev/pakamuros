<template>

    <div>

        <v-text-field solo type="search"
            filled
            rounded
            dense
            class="ml-3"
            placeholder="N° Triaje"
            v-model="form.IdTriaje"
            append-icon="mdi-magnify"
            hide-details="auto"
            :error="form.errors.has('IdTriaje')"
            :error-messages="form.errors.get('IdTriaje')"
            @search="getTriaje()"
            @click:append="getTriaje()"
        ></v-text-field>

        <!-- <v-btn small class="ml-3"
            color="orange"
            rounded dark depressed
            @click="$refs.BuscarTriaje.openForm()"
        >
            <v-icon left small>mdi-magnify</v-icon>
            Triaje
        </v-btn> -->
    </div>
</template>

<script>
import { mapActions } from 'vuex'

export default {
    data() {
        return {
            form: new Form({
                IdTriaje: null,
            }),

            loading: false
        }
    },

    methods: {
        ...mapActions({
            buscarPacientePorDocumento: 'emergencia/repo/buscarPacientePorDocumento',
        }),

        async getTriaje(){
            if( !this.form.IdTriaje ){
                this.$toast('error', 'Ingrese el codigo de triaje')
                this.form.errors.set('IdTriaje', 'Ingrese el codigo de triaje')
                return
            }

            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/triajes/${this.form.IdTriaje}`)
                const triaje = data.data
                this.form.IdOrigenAtencion = triaje.IdOrigenAtencion
                this.form.IdServicioIngreso = triaje.IdServicio
                this.form.IdTipoGravedad = triaje.IdTipoGravedad

                //buscar si el paciente tiene historia y cargar en automatico
                const paciente = await this.buscarPacientePorDocumento({
                    IdDocIdentidad: triaje.IdDocIdentidad,
                    NroDocumento: triaje.NroDocumento,
                })

                if( paciente ){
                    this.form.IdPaciente = paciente.IdPaciente
                    this.$refs.AdmisionPaciente.getPaciente(paciente.IdPaciente)
                }
            } catch (error) {
                if(error.response.status==404){
                    this.$toast('error', 'No se encontro el triaje')
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
