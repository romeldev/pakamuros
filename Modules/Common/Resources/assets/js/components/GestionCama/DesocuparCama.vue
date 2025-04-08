<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
        persistent
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ _title.toUpperCase() }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <div v-if="cama" class="text-center alert alert-info" outlined>
                    La cama esta ocupada por el paciente <b>{{ cama.Paciente.ApellidosNombres }}</b>. <br>
                    ¿Desea desocupar la cama?
                </div>
            </v-card-text>
            <v-card-actions>
                <v-btn class="error" block text @click="onSubmit()" :loading="saving">
                    DESOCUPAR
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-bed-empty',
            title: 'CAMA',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                IdCama: null,
            }),
            cama: null,
        }
    },

    computed: {
        _title() {
            return this.cama ? `${this.cama.Tipo} ${this.cama.Codigo}` : this.title
        }
    },

    methods: {
        async open(item) {
            this.dialog = true
            this.cama = item            
        },

        close() {
            this.dialog = false
            this.cama = null
            this.form.reset()
            this.form.clear()
        },

        async onSubmit() {
            try {
                this.saving = true
                const { data } = await axios.put(`/common/camas/${this.cama.IdCama}/desocupar`)
                this.close();
            } catch (error) {
                if(error.response.status===404) {
                    this.$toast('error', 'La cama no existe')
                }
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
