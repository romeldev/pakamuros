<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="HISTORIAL DE ATENCIONES">
            <v-icon size="32" color="#f0f8ff">mdi-account-file-text</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
                    <b>{{ title }}</b>
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        disable-pagination hide-default-footer class="elevation-2 rounded">
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }">
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }">
                            <v-chip x-small dark :color="item.EstadoCuentaColor">{{ item.EstadoCuenta }}</v-chip>
                        </template>

                        <template v-slot:[`item.LlegoAlServicio`]="{ item }">
                            <v-icon color="green" v-if="item.LlegoAlServicio" small
                                title="Confirmado">mdi-check</v-icon>
                            <v-icon color="error" v-else small title="Pendiente">mdi-clock-outline</v-icon>
                        </template>
                        <template v-slot:[`item.TipoPaciente`]="{ item }">
                            <v-chip x-small dark v-if="item.TipoPaciente === 'Adulto'" color="primary">Adulto</v-chip>
                            <v-chip x-small dark v-else color="warning">Pediátrico</v-chip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-btn x-small rounded outlined color="info"
                                @click="$router.push({ name: 'obstetricia.atencion.index', params: { id: item.IdAtencion } })">
                                Atención
                            </v-btn>

                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="$refs.Nacimientos.open(item)">
                                        <!-- v-if="$canItem('EstadoCuenta', 'Modificar')" -->
                                        <v-list-item-title>
                                            <v-icon small left>mdi-baby</v-icon>
                                            Nacimientos
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generatePapeleta(item)" :disabled="!item.TieneAlta">
                                        <!-- v-if="item.TieneAlta" Opcion -->
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text"
                                                left>mdi-file-document-arrow-right-outline</v-icon>
                                            Papeleta
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generateHistoria(item)" :disabled="!item.TieneAlta">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-file-account-outline</v-icon>
                                            Historia
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generateEpicrisis(item)" :disabled="!item.TieneAlta">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-file-replace-outline</v-icon>
                                            Epicrisis
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item :disabled="item.TieneAlta">
                                        <v-list-item-title v-if="item.Estancias.length < 2"
                                            @click="generateBrazalete(item)" class="cyan--text">
                                            <v-icon small class="cyan--text" left>mdi-printer</v-icon>
                                            Brazalate
                                        </v-list-item-title>
                                        <v-menu bottom offset-x open-on-hover v-else>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-list-item v-bind="attrs" v-on="on" class="pl-0"
                                                    :disabled="item.TieneAlta">
                                                    <v-list-item-title class="cyan--text">
                                                        <v-icon small class="cyan--text" left>mdi-watch</v-icon>
                                                        Brazalate
                                                    </v-list-item-title>
                                                </v-list-item>
                                            </template>
                                            <v-list dense>
                                                <v-list-item v-for="(row, index) in item.Estancias" :key="index"
                                                    @click="generateBrazalete(item, row.IdEstancia)">
                                                    <v-list-item-title class="primary--text">
                                                        <v-icon small left class="primary--text">mdi-printer</v-icon>
                                                        {{ row.Servicio }}
                                                    </v-list-item-title>
                                                </v-list-item>
                                            </v-list>
                                        </v-menu>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                        </template>
                    </v-data-table>
                           <v-col cols="12" sm="10" md="10">
                    <v-pagination v-model="form.page" :length="pageCount" total-visible="7"
                        @input="getData(false)"></v-pagination>
                </v-col>
                    <!-- <v-alert v-else type="error" class="mt-2">
                        No hay datos de historial disponibles.
                    </v-alert> -->
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>

export default {
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'FORMATOS',
            apiResource: '/obstetricia/atenciones',
            loading: false,
            dialog: false,
             pageCount: 0,
              form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: null,
                BuscarPor: 'NroCuenta',
                SoloSinEgreso: '1',
                BuscarTexto: null,
                IdServicio: null,
                SoloSinEgreso: '1',
                page: 1,
            }),



            headers: [
              
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'FORMATO', value: 'actions', width: 60, align: 'center' },
            ],

            emerHospi: [2, 3],
            ce: 1,
            items: [],
            loadedData: false,
            options: {
                page: 1,
                itemsPerPage: 10,
            },


        }
    },


    methods: {

        open() {
            this.dialog = true
            if (!this.loadedData) this.getData()
        },

        close() {
            this.dialog = false
        },

        async getData(resetPage = true) {

            if (resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await this.form.get(this.apiResource, { params })
                console.log("hola mundo")
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        printEpicrisis(IdAtencion) {
            const url = `/emergencia/atenciones/${IdAtencion}/epicrisis`
            window.open(url, '_blank');
        },
    }
}
</script>

<style scoped>
.data-table>>>thead th {
    background: #124A71 !important;
}

.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 2px;
}
</style>
