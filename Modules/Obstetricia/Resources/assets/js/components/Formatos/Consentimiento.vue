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
                    <!-- <div class="d-flex justify-end mb-3">
                        <v-btn rounded class="ml-3" x-small color="primary">
                            <v-icon small>mdi-plus</v-icon>&nbsp;Hoja de valoración
                        </v-btn>
                    </div> -->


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


                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="goReport(item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon left x-small color="success"> mdi-printer </v-icon>
                                            GENERAR CONSENTIMIENTO GENEREAL
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="goReport(item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon left x-small color="success"> mdi-printer </v-icon>
                                            GENERAR CONSENTIMIENTO PARTO
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                        </template>
                    </v-data-table>
                    <!-- <v-col cols="12" sm="12">
                        <HojaValoracion  ref="HojaValoracion" />
                    </v-col> -->
                    <v-col cols="12" sm="12">
                        <Escalas ref="Escalas" />
                    </v-col>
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
import Escalas from '../../../../../../Enfermeria/Resources/assets/js/components/EscalaAtencionDetalle/Index.vue'


export default {
    props: {
        IdAtencion: { type: Number },
    },
    components: {
        Escalas,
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

                { text: 'Id Cuenta', value: 'IdCuenta', align: 'center' },
                { text: 'Paciente', value: 'Paciente', align: 'center' },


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

        async getData() {
            try {
                this.loading = true;

                const { data } = await axios.get(`${this.apiResource}/${this.IdAtencion}/historial`);

                this.items = [data.data]; // 👈 lo envolvemos en un array
                this.itemsLoaded = true;
            } catch (error) {
                console.error(error.message);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },
        goReport(item) {
            if (!item || !item.IdAtencion) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdAtencion}/report`;
            window.open(url, '_blank');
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
