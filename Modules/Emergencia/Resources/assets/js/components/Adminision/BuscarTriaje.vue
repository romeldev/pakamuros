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
        async getTriaje(){
            if( !this.form.IdTriaje ){
                this.$toast('error', 'Ingrese el codigo de triaje')
                this.form.errors.set('IdTriaje', 'Ingrese el codigo de triaje')
                return
            }

            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/triajes/${this.form.IdTriaje}`)
                console.log(data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
