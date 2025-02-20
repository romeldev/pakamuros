<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn icon @click="getData()" :loading="loading">
                <v-icon color="primary">mdi-reload</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-card outlined>
                        <v-card-subtitle class="py-2">
                            <v-icon left>mdi-web</v-icon>
                            <b>CORRELATIVO</b>
                        </v-card-subtitle>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        type="number" clearable
                                        label="Inicial"
                                        v-model="form.CorreWeb.Inicial"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreWeb.Inicial')"
                                        :error-messages="form.errors.get('CorreWeb.Inicial')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        type="number" clearable
                                        label="Final"
                                        v-model="form.CorreWeb.Final"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreWeb.Final')"
                                        :error-messages="form.errors.get('CorreWeb.Final')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        type="number" clearable
                                        label="Actual"
                                        v-model="form.CorreWeb.Actual"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreWeb.Actual')"
                                        :error-messages="form.errors.get('CorreWeb.Actual')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-card outlined>
                        <v-card-subtitle class="py-2">
                            <v-icon left>mdi-monitor</v-icon>
                            <b>CORRELATIVO</b>
                        </v-card-subtitle>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        label="Inicial" clearable
                                        v-model="form.CorreDesk.Inicial"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreDesk.Inicial')"
                                        :error-messages="form.errors.get('CorreDesk.Inicial')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        label="Final" clearable
                                        v-model="form.CorreDesk.Final"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreDesk.Final')"
                                        :error-messages="form.errors.get('CorreDesk.Final')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12">
                                    <v-text-field dense outlined
                                        label="Actual" clearable
                                        v-model="form.CorreDesk.Actual"
                                        hide-details="auto"
                                        :error="form.errors.has('CorreDesk.Actual')"
                                        :error-messages="form.errors.get('CorreDesk.Actual')"
                                        :readonly="readonly"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>

        <v-card-actions v-if="$canItem('SisConfigFua', 'Modificar')">
            <v-spacer></v-spacer>
            <v-btn class="primary" @click="onSubmit()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-file-document-alert-outline',
            title: 'CONFIGURACIÓN DE FUA',
            loading: false,

            form: new Form({
                CorreWeb: {
                    Inicial: '',
                    Final: '',
                    Actual: '',
                },

                CorreDesk: {
                    Inicial: '',
                    Final: '',
                    Actual: '',
                },
            }),

            items: [],
            saving: false,
        }
    },

    mounted() {
        this.getData()
    },

    computed: {
        readonly() {
            return false;
        }
    },

    methods: {


        async getData() {
            this.form.clear()
            this.form.reset()
            try {
                this.loading = true
                const { data } = await axios.get('/sis/config-fua')
                this.form.fill(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener catalogos')
            } finally {
                this.loading = false
            }

        },
        async onSubmit() {
            try {
                this.saving = true
                const { data } = await this.form.post(`/sis/config-fua`)
                this.form.fill(data.data)
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', `Error al guardar la configuracion del FUA`)
            } finally {
                this.saving = false
            }
        },
    },
}
</script>

<style>

</style>
