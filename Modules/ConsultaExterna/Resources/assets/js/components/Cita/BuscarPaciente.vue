<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-btn @click="$emit('click:new')" x-small rounded class="primary ml-3">
                    Nuevo
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-3">
                    <v-col cols="12">
                        <v-row>
                            <!-- NroDocumento -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense outlined
                                    type="search"
                                    label="N° Documento"
                                    v-model="form.NroDocumento"
                                    hide-details="auto"
                                    :error="form.errors.has('NroDocumento')"
                                    :error-messages="form.errors.get('NroDocumento')"
                                    @search="getData()"
                                    ref="NroDocumento"
                                    autofocus
                                ></v-text-field>
                            </v-col>

                            <!-- NroHistoriaClinica -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense outlined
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
                                <v-text-field dense outlined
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

                    <!-- Resultados -->
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            :loading="loading"
                            mobile-breakpoint="0"
                            fixed-header
                            height="360"
                        >
                            <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                                {{ item.FechaNacimiento | moment('DD/MM/YYYY') }}
                            </template>
                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn @click="$emit('click:select', item )" icon small>
                                    <v-icon small>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <div style="width: 120px;">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Item por pagina"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </div>
                <v-pagination class="mx-auto"
                    v-model="page"
                    :length="pageCount"
                    total-visible="7"
                    @input="getData(false)"
                ></v-pagination>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-account-search',
            title: 'BUSCAR PACIENTE',
            apiResource: '/emergencia/pacientes',
            dialog: false,
            loading: false,

            form: new Form({
                NroDocumento: null,
                NroHistoriaClinica: null,
                AppelidosNombres: null,
            }),

            headers: [
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'Sexo', value: 'Sexo' },
                { text: '', value: 'select', width: 80 },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
        }
    },

    methods: {

        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
