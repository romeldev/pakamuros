<template>
    <div class="d-flex">
        <v-text-field type="search"
            filled
            dense
            rounded

            class="ml-3"
            placeholder="N° Triaje"
            v-model="form.IdTriaje"
            append-icon="mdi-magnify"
            hide-details="auto"
            :error="form.errors.has('IdTriaje')"
            :error-messages="form.errors.get('IdTriaje')"
            @search="getTriaje()"
            @click:append="getTriaje()"
            :loading="loading"
            :disabled="form.TieneTriaje"
            width="150px"
        ></v-text-field>

        <v-btn icon class="ml-1"
            v-if="form.TieneTriaje"
            @click="removeTriaje"
        >
            <v-icon>mdi-delete</v-icon>
        </v-btn>
    </div>
</template>

<script>
export default {

    props: {
        form: { type: Object },
        paciente: { type: Object },
    },

    data() {
        return {
            // form: new Form({
            //     IdTriaje: null,
            // }),
            loading: false
        }
    },

    methods: {
        removeTriaje() {
            this.form.clear()
            this.form.reset()
            this.$emit('update:paciente', {})
        },

        async getTriaje(){
            if( !this.form.IdTriaje ){
                this.$toast('error', 'Ingrese el codigo de triaje')
                this.form.errors.set('IdTriaje', 'Ingrese el codigo de triaje')
                return
            }

            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/triajes/${this.form.IdTriaje}`)
                this.$emit('loaded', {item: data.data})
            } catch (error) {
                if(error.response.status==404){
                    this.$toast('error', 'No se encontro el triaje', { align: 'center'})
                }else {
                    this.$toast('error', error.message)
                }
                this.$emit('loaded', {item: null})
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
    /deep/ .v-text-field{
        width: 150px;
    }
</style>