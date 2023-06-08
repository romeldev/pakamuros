<template>
    <v-dialog
        v-model="dialog"
        scrollable width="420"
        persistent
    >
        <v-card>
            <v-card-title>
                <v-icon left color="error">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3"
                            label="Motivo*"
                            v-model="form.Motivo"
                            hide-details="auto"
                            :error="form.errors.has('Motivo')"
                            :error-messages="form.errors.get('Motivo')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="error" @click="onDelete()"
                    :loading="deleting"
                >
                    Aceptar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: ['IdAtencion'],

    data() {
        return {
            icon: 'mdi-alert',
            title: 'REVERTIR EGRESO',
            dialog: false,
            deleting: false,

            form: new Form({
                IdAtencion: null,
                Motivo: null,
            }),
        }
    },

    mounted() {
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

        async onDelete() {
            try {
                this.deleting = true
                const {data} = await this.form.delete(`/emergencia/atenciones/${this.IdAtencion}/alta`)
                const res = data.data
                this.$toast('success', res.message)
                this.$emit('submited', res)
                this.close()
            } catch (error) {
                if(error?.response?.status!==422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.deleting = false
            }
        },
    }
}
</script>

<style>

</style>
