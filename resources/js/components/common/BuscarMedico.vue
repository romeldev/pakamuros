<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-row class="pt-3">
                    <v-col cols="12">
                        <v-row>
                            <v-col cols="2">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.CodigoPlanilla"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoPlanilla')"
                                    :error-message="form.errors.get('CodigoPlanilla')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="2">
                                <v-text-field dense outlined
                                    label="Ap.Paterno"
                                    v-model="form.ApellidoPaterno"
                                    hide-details="auto"
                                    :error="form.errors.has('ApellidoPaterno')"
                                    :error-message="form.errors.get('ApellidoPaterno')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="2">
                                <v-text-field dense outlined
                                    label="Ap.Materno"
                                    v-model="form.ApellidoMaterno"
                                    hide-details="auto"
                                    :error="form.errors.has('ApellidoMaterno')"
                                    :error-message="form.errors.get('ApellidoMaterno')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="4">
                                <v-text-field dense outlined
                                    label="Nombres"
                                    v-model="form.Nombres"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombres')"
                                    :error-message="form.errors.get('Nombres')"
                                ></v-text-field>
                            </v-col>

                            <v-col cols="2">
                                <v-btn-toggle dense>
                                    <v-btn @click="buscar()">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <v-btn @click="clearForm()">
                                        <v-icon>mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-filtering
                            disable-sort
                        >
                            <template v-slot:[`item.esActivo`]="{ item }" >
                                <v-icon color="success" small
                                    v-if="item.esActivo=='1'"
                                >mdi-check</v-icon>
                            </template>

                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-doctor',
            title: 'Buscar Medicos',
            loading: false,
            dialog: false,
            form: new Form({
                IdEspecialidad: null,
                CodigoPlanilla: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
            }),

            headers: [
                { value: 'actions', text: '' },
                { value: 'CodigoPlanilla', text: 'Codigo.P' },
                { value: 'ApellidoPaterno', text: 'Ap.Paterno' },
                { value: 'ApellidoMaterno', text: 'Ap.Materno' },
                { value: 'Nombres', text: 'Nombres' },
                { value: 'Especialidad', text: 'Especialidad' },
                { value: 'Colegiatura', text: 'Colegiatura' },
                { value: 'esActivo', text: 'Activo', align: 'center' },
            ],

            items: [],
        }
    },

    mounted() {
    },

    methods: {
        selectItem(item) {
            this.$emit('selected', item)
        },

        openForm(IdEspecialidad=null) {
            this.form.IdEspecialidad = IdEspecialidad
            this.buscar()
            this.dialog = true
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
        },

        async buscar() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get('/buscar/medicos', {params})
                this.items = data.filter(x => x.esActivo=='1')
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
