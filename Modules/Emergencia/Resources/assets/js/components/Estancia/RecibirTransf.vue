<template>
    <v-dialog>
        <v-card>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {

    },

    methods: {
        openForm(IdEstancia){
            try {
                this.loadingMeta = true
                const {data} = await this.form.get(`/emergencia/transferencias/${IdTransferencia}/show-for-receive`)
            } catch (error) {
                
            } finally {
                this.loadingMeta = false
            } 
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const {data} = await this.form.get()
            } catch (error) {
                
            } finally {
                this.loadingMeta = false
            }
        }
    }
}
</script>

<style>

</style>