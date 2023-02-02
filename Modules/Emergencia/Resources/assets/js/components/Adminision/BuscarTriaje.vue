<template>
    <div class="d-flex">
        <v-text-field type="search"
            filled
            dense
            rounded
            class="ml-3 triaje-input"
            placeholder="N° Triaje"
            v-model="form.IdTriaje"
            :append-icon="isNew?'mdi-magnify': ''"
            hide-details="auto"
            :error="form.errors.has('IdTriaje')"
            :error-messages="form.errors.get('IdTriaje')"
            @search="getTriaje()"
            @click:append="getTriaje()"
            :loading="loading"
            :disabled="form.TieneTriaje"
            :readonly="!isNew"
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
            loading: false
        }
    },

    computed: {
        isNew() {
            return !this.form.IdAtencion
        }
    },

    methods: {
        removeTriaje() {
            this.form.clear()
            this.form.reset()
            this.$emit('update:paciente', {})
        },

        async getTriaje(){
            try {
                this.loading = true
                const params = {
                    IdTriaje: this.form.IdTriaje,
                }
                // const {data} = await this.form.get(`/emergencia/admisiones/consulta/triaje-ingreso`, {params})
                const {data} = await this.form.get(`/emergencia/triajes/${this.form.IdTriaje}/admision`)
                this.$emit('loaded', {item: data.data})
            } catch (error) {
                // if(error.response.status==404){
                //     this.$toast('error', 'No se encontro el triaje', { align: 'center'})
                // }else {
                //     this.$toast('error', error.message)
                // }
                // this.$emit('loaded', {item: null})
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
    /* /deep/ .v-text-field{
        width: 150px;
        text-align: center
    } */

    .triaje-input >>> input {
        width: 100px;
        text-align: center
    }
</style>
