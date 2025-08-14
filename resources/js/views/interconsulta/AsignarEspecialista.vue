<template>
    <v-row justify="center">
        <v-dialog v-model="dialog" scrollable max-width="360px">

            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left>mdi-account</v-icon>
                    {{ title }}
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text style="height: 300px;" class="pa-0">
                    <v-list class="pt-0" dense>
                        <!-- <v-list-item-group v-model="selectedItem" color="orange"> -->
                            <v-list-item v-for="(item, i) in items" :key="i" :value="item">
                                <v-list-item-content>
                                    <v-list-item-title v-text="item.Nombre"></v-list-item-title>
                                </v-list-item-content>

                                <v-list-item-action>
                                    <v-btn icon small
                                        :disabled="selecting && item.IdMedico !== selecting"
                                        :loading="!!selecting && item.IdMedico === selecting"
                                        @click="onSubmit(item)"
                                    >
                                        <v-icon color="blue lighten-1">mdi-cursor-pointer</v-icon>
                                    </v-btn>
                                </v-list-item-action>
                            </v-list-item>
                        <!-- </v-list-item-group> -->
                    </v-list>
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
            selectedItem: null,
            selecting: null,
            items: [],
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
                        this.selectedItem = exists
                    }
                }
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit(especialista) {
            if(!!this.selecting) return
            try {
                this.selecting = especialista.IdMedico
                const params = {
                    IdMedico: especialista.IdMedico
                }
                const { data } = await axios.put(`/common/interconsultas/${this.solicitud.IdInterconsulta}/especialista`, params)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.selecting = null
            }
        }
    }
}
</script>