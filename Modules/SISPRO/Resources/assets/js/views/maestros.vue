<template>
    <v-row class="ma-3">
        <v-col cols="12" sm="4" md="3" lg="2" v-for="(maestro, i) in maestros" :key="i">
            <v-card outlined @click="maestros">
                <v-card-title>
                    {{  maestro.title }}
                </v-card-title>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>

export default {
    data() {
        return {
            loading: false,
            maestros: [
                {
                    routeName: 'sis.maestros.preventivos',
                    title: 'PREVENTIVOS',
                    color: '#00609A',
                }
            ],
        }
    },

    mounted() {
        // this.getData();
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const {data} = await axios.get('/sis/maestros')
                this.maestros = data.data
            } catch (error) {
                this.$toast('error', 'Error al cargar los maestros')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
