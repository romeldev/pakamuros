<template>
    <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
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

                <v-row>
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
                                    @search="onSearch()"
                                    ref="NroDocumento"
                                    autofocus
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
                                    @search="onSearch()"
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
                                    @search="onSearch()"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

                <v-data-table
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    :loading="loading"
                    :options.sync="options"
                    :server-items-length="totalItems"
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                        {{ item.FechaNacimiento | moment('DD/MM/YYYY HH:mm') }}
                    </template>
                    <template v-slot:[`item.actions`]="{ item }" >
                        <v-btn @click="$emit('click:select', {item} )" icon small>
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
            title: 'BUSCARDOR - PACIENTES',
            loading: false,
            dialog: false,

            form: new Form({
                NroDocumento: null,
                NroHistoriaClinica: null,
                AppelidosNombres: null,
            }),

            headers: [
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Ficha Familiar', value: 'FichaFamiliar' },
                { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'Tipo', value: 'DescripcionTipoNumeracion' },
                { text: '', value: 'actions' },
            ],

            items: [],

            meta: { },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                this.getData()
            },
        },
    },

    mounted() {
        // this.getData()
    },

    methods: {
        open(){
            this.form.reset()
            this.form.clear()
            this.dialog = true
        },

        close(){
            this.form.reset()
            this.form.clear()
            this.dialog = false
        },

        onSearch() {
            if(this.options.page==1){
                this.getData()
            }else {
                this.options.page = 1
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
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
