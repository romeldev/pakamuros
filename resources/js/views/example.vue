<template>
    <v-card outlined width="500" class="mx-auto mt-5">
        <v-card-text>
            <v-btn @click="onTest()" class="mx-auto" :loading="testing">Test</v-btn>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data() {
        return {
            testing: false
        }
    },

    methods: {
        async onTest() {
            try {
                this.testing = true;
                const {data} = axios.get('/test');            
            } catch (error) {
                console.error(error.message);
                this.$toast('error', 'Error al realizar la operación')
            } finally {
                this.testing = false;
            }
        }
    }
}
</script>

<style>

</style>