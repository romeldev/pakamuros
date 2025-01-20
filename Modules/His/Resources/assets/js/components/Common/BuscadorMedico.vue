<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined clearable
                    label="Profesional de la Salud"
                    :items="medicos"
                    placeholder="Médico"
                    v-model="medicoId"
                    return-object
                    hide-details="auto"
                    class="input-prepend"
                    @keyup="buscarMedico($event)"
                    @change="medicoChange($event)"
                    prepend-inner-icon="mdi-doctor"
                    :error="error"
                    :error-messages="errorMessages"
                    :disabled="disabled"
                >
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
        medico: { type: Array, default: [] },
        disabled: { type: Boolean, default: false },
    },

    data() {
        return {
            medicos: [],
            medicoId: null,

            loading: false,
        }
    },

    watch: {
        medico(newData) {
            this.medicos = newData;
            this.medicoId =  this.medicos.length > 0 ? this.medicos[0].value : null
        }
    },

    methods: {

        async buscarMedico(event){
            const dato = event.target.value
            if (dato.length >= 3) {
                this.loading = true
                try {
                const {data} = await axios.post('/his/buscar/medico',{
                    data : event.target.value
                });
                this.medicos = data
                } catch (error) {
                    this.$toast("error", error.message);
                } finally {
                    this.loading = false
                }
            }
            
        },

        medicoChange(event){
           
            if (!this.medicoId) {
                this.medicos = []
            }
            this.$emit('selected',event)
            
        },

        clear(){
            this.medicos = []
            this.medicoId = null
        }

    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
