<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined clearable
            :loading="loading"
            label="Paciente"
            :items="pacientes"
            placeholder="Paciente [Apellidos y Nombres]"
            v-model="pacienteId"
            hide-details="auto"
            class="input-prepend"
            @change="pacienteChange()"
            @keyup="buscarPaciente($event)"
            @input="onInput($event)"
            prepend-inner-icon="mdi-account-search"
        >
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            pacientes: [],
            pacienteId: null,

            loading: false,
            temporizador: null,
        }
    },

    methods: {

        async buscarPaciente(event){
            this.$emit('input', event);
            const dato = event.target.value
            clearTimeout(this.temporizador);
            this.temporizador = setTimeout(async() => {
                try {
                    const {data} = await axios.post('/emergencia/buscar-paciente',{
                        data : event.target.value
                    });
                    this.pacientes = data
                } catch (error) {
                    this.$toast("error", error.message);
                } finally {
                    this.loading = false
                }
            }, 300); 
  
        },

        pacienteChange(){
            if (!this.pacienteId) {
                this.pacientes = []
            }
            this.$emit('selected',this.pacienteId)
            
        },

        limpiarRegistro(){
            this.pacienteId = null
        },

        /*onInput(event) {
            console.log('event:::'+event);
            this.$emit('input', event);
        }*/


    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
