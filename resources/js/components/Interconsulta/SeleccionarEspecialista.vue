<template>
    <v-row justify="center">
        <v-dialog v-model="dialog" persistent scrollable max-width="500px">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-account</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <!-- <v-divider class="ma-0"></v-divider> -->
                <v-card-text class="mt-2">
                    <v-row>
                        <v-col cols="12">
                            <v-autocomplete dense
                                :items="items"
                                item-value="IdMedico"
                                item-text="Nombre"
                                placeholder="Seleccionar..."
                                v-model="form.IdMedico"
                                hide-details="auto"
                                :error="form.errors.has('IdMedico')"
                                :error-messages="form.errors.get('IdMedico')"
                                :loading="loading || saving"
                                :disabled="saving"
                                rounded
                                filled
                                @change="onSubmit"
                                clearable
                            >
                                <template #append>
                                    <v-icon>mdi-magnify</v-icon>
                                </template>
                            </v-autocomplete>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-account',
            title: 'Seleccionar Especialista',
            dialogm1: '',
            dialog: false,
            loading: false,
            solicitud: null,
            saving: false,
            items: [],

            form: new Form({
                IdMedico: null
            }),
        }
    },

    watch: {
        dialog: {
            handler(value) {
                if (!value) {
                    this.close()
                }
            }
        }
    },


    methods: {
        open(solicitud) {
            this.dialog = true
            this.solicitud = solicitud
            this.getItems()
        },

        close() {
            this.dialog = false
            this.solicitud = null
            this.items = []
            this.selectedItem = null
        },

        async getItems() {
            try {
                this.loading = true
                const params = {
                    IdEspecialidad: this.solicitud.IdEspecialidad
                }
                const { data } = await axios.get(`/common/interconsultas/buscar/especialistas`, { params })
                this.items = data.data

                if (this.solicitud.IdEspecialista) {
                    let exists = this.items.find(i => i.IdMedico === this.solicitud.IdEspecialista)
                    if (exists) {
                        this.form.IdMedico = exists.IdMedico
                    }
                }
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            if(!!this.saving) return
            try {
                this.saving = true
                const { data } = await this.form.put(`/common/interconsultas/${this.solicitud.IdInterconsulta}/especialista`)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>