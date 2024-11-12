<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text
                    @click="onSignature()"
                    :loading="saving"
                >
                    Firmar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'FIRMAR',
            apiResource: '/firma/firmar',
            dialog: false,
            saving: false,

            form: new Form({
                id: null
            }),

            action: null,
        }
    },

    mounted() {
        this.open()
    },


    methods: {
        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },


        async onSignature() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDiagnostico}`
                const {data} = await this.form.submit(method, url)
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
