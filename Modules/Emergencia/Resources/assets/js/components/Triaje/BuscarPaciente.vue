<template>
    <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown" >
        <v-card >
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left>{{icon}}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>
                        <v-btn @click="closeForm()" icon>
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>

                    <!-- fitro -->
                    <v-col cols="12">
                        <v-row>
                            <!-- NroDocumento -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense
                                    type="search"
                                    label="N° Documento"
                                    v-model="form.NroDocumento"
                                    hide-details="auto"
                                    :error="form.errors.has('NroDocumento')"
                                    :error-messages="form.errors.get('NroDocumento')"
                                    @search="getData()"
                                ></v-text-field>
                            </v-col>

                            <!-- NroHistoriaClinica -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense
                                    type="search"
                                    label="N° Historia"
                                    v-model="form.NroHistoriaClinica"
                                    hide-details="auto"
                                    :error="form.errors.has('NroHistoriaClinica')"
                                    :error-messages="form.errors.get('NroHistoriaClinica')"
                                    @search="getData()"
                                ></v-text-field>
                            </v-col>

                            <!-- AppelidosNombres -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense
                                    type="search"
                                    label="Apellidos"
                                    v-model="form.AppelidosNombres"
                                    hide-details="auto"
                                    :error="form.errors.has('AppelidosNombres')"
                                    :error-messages="form.errors.get('AppelidosNombres')"
                                    @search="getData()"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    disable-filtering
                    disable-pagination
                    disable-sort
                    :loading="loading"
                    :options.sync="options"
                    :server-items-length="totalItems"
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                        {{ item.FechaNacimiento | moment('DD/MM/YYYY HH:mm') }}
                    </template>
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn @click="onSelect(item)" icon small
                            :disabled="loadingItem"
                        >
                            <v-icon small>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'BUSCAR PACIENTE',
            dialog: false,
            loading: false,
            loadingItem: false,

            form: new Form({
                NroDocumento: null,
                NroHistoriaClinica: null,
                ApellidosNombres: null,
            }),

            headers: [
                { value: 'select', text: '' },
                { value: 'NroHistoriaClinica', text: 'Historia' },
                { value: 'NroDocumento', text: 'Documento' },
                { value: 'ApellidosNombres', text: 'Paciente' },
                { value: 'FechaNacimiento', text: 'F.Nacimiento' },
            ],

            items: [],

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
            initLoad: false,
        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                if(!this.initLoad){
                    this.loadAtInit = true
                }else{
                    this.getData()
                }
            },
        },
    },


    methods: {
        async onSelect(item) {
            const paciente = await this.getItem(item.IdPaciente)
            this.$emit('click:select', {item: paciente} ) 
        },

        openForm() {
            this.dialog = true
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.totalItems = 0
            this.options.page = 1
            this.items = []
        },

        async getItem(IdPaciente) {
            try {
                this.loadingItem = true
                const {data} = await this.form.get(`/emergencia/pacientes/${IdPaciente}`)
                return data.data
            } catch (error) {
                this.$toast('error', 'No se pudo recuperar la informacion del paciente')
                return null
            } finally {
                this.loadingItem = false
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get('/emergencia/pacientes', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>