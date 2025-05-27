<template>
    <v-row>
        <v-col cols="12">
            <v-card outlined>
            <v-card-title>
                <v-icon left>mdi-file-multiple</v-icon>
                <b>FORMATERÍA</b>
                <v-btn class="indigo ml-3" rounded dark small @click="onPrint()" :loading="printing">
                    <v-icon left small>mdi-printer</v-icon>
                    IMPRIMIR
                </v-btn>

                <v-spacer></v-spacer>

                <v-btn color="info" rounded small
                    @click="openFua()"
                    v-if="atencion.IdFua"
                >
                    <v-icon left>mdi-grid</v-icon> FUA
                </v-btn>

                <v-menu offset-y v-if="atencion.IdFua">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn icon small v-bind="attrs" v-on="on"
                            :loading="synchronizingFua"
                            title="Sincronizar FUA"
                            :disabled="!ateCeEditable"
                        >
                            <v-icon>mdi-update</v-icon>
                        </v-btn>
                    </template>
                    <v-list dense class="py-0">
                        <v-list-item @click="onSyncFua(atencion.IdFua, 'farmacia')">
                            <v-icon small left class="pink--text">mdi-hospital-building</v-icon>
                            <v-list-item-title class="pink--text">Farmacia</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(atencion.IdFua, 'diagnosticos')">
                            <v-icon small left class="primary--text">mdi-loupe</v-icon>
                            <v-list-item-title class="primary--text">Diagnósticos</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(atencion.IdFua, 'procedimientos')">
                            <v-icon small left class="warning--text">mdi-tools</v-icon>
                            <v-list-item-title class="warning--text">Procedimientos</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>

            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined clearable :items="printers" label="Impresora de Oficio"
                            v-model="form.IdPrinterOficio" hide-details="auto" :error="form.errors.has('IdPrinterOficio')"
                            :error-messages="form.errors.get('IdPrinterOficio')">
                            <template v-slot:item="{ item }">
                                <v-list-item-content>
                                    <v-list-item-title>{{ item.Nombre }}</v-list-item-title>
                                    <v-list-item-subtitle>{{ item.Conexion }}</v-list-item-subtitle>
                                </v-list-item-content>

                                <v-list-item-action>
                                    <v-chip x-small :color="item.Online ? 'success' : 'error'">
                                        {{ item.OnlineStatus }}
                                    </v-chip>
                                </v-list-item-action>
                            </template>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined clearable :items="printers" label="Impresora de Tiket"
                            v-model="form.IdPrinterTicket" hide-details="auto" :error="form.errors.has('IdPrinterTicket')"
                            :error-messages="form.errors.get('IdPrinterTicket')">
                            <template v-slot:item="{ item }">
                                <v-list-item-content>
                                    <v-list-item-title>{{ item.Nombre }}</v-list-item-title>
                                    <v-list-item-subtitle>{{ item.Conexion }}</v-list-item-subtitle>
                                </v-list-item-content>

                                <v-list-item-action>
                                    <v-chip x-small :color="item.Online ? 'success' : 'error'">
                                        {{ item.OnlineStatus }}
                                    </v-chip>
                                </v-list-item-action>
                            </template>
                        </v-autocomplete>
                    </v-col>

                    <v-col cols="12">
                        <v-treeview :open="openLevel" v-model="form.Reportes" :items="reports" outlined class="elevation-2 rounded"
                            :selection-type="selectionType" selectable :open-all="true" open-on-click return-object>
                            <template v-slot:prepend="{ item }">
                                <v-icon v-if="item.error" color="error" :title="item.error">
                                    mdi-alert-octagram
                                </v-icon>
                                <v-icon v-if="item.success" color="success">
                                    mdi-check
                                </v-icon>
                            </template>
                            <template v-slot:append="{ item }">
                                <v-icon v-if="item.error" color="error" title="DOWNLOAD FILE" @click="openNewTab(item)">
                                    mdi-file-pdf-box
                                </v-icon>
                            </template>
                        </v-treeview>

                        <ErrorMessage v-if="form.errors.has('Reportes')" :message="form.errors.get('Reportes')" />
                    </v-col>

                    <!-- <v-col cols="12">
                        <pre>{{ form.Reportes }}</pre>
                    </v-col> -->
                </v-row>
            </v-card-text>
        </v-card>
        </v-col>
    </v-row>
</template>

<script>
import { mapState, mapActions } from 'vuex'

export default {
    props: {
        atencion: { type: Object, default: () => { } },
        odontoEvaluacion: { type: Object, default: () => { } },
        recetasFarm: { type: Array, default: () => [] },
        recetasServ: { type: Array, default: () => [] },
        solicitudesProcedimientos: { type: Array, default: () => [] },
        ordenesTerapias: { type: Array, default: () => [] },
        interconsultas: { type: Array, default: () => [] },
    },

    data() {
        return {
            selectionType: 'leaf',
            selection: [],
            printResults: [],

            form: new Form({
                IdPrinterOficio: null,
                IdPrinterTicket: null,

                Reportes: [],
            }),

            printing: false,

            openLevel: [],

            synchronizingFua: false,
        }
    },

    watch: {
        'form.IdPrinterOficio'(value) {
            localStorage.setItem('ce.IdPrinterOficio', value)
        },
        'form.IdPrinterTicket'(value) {
            localStorage.setItem('ce.IdPrinterTicket', value)
        },
    },

    mounted() {
        this.form.IdPrinterOficio = localStorage.getItem('ce.IdPrinterOficio') ? parseInt(localStorage.getItem('ce.IdPrinterOficio')) : null
        this.form.IdPrinterTicket = localStorage.getItem('ce.IdPrinterTicket') ? parseInt(localStorage.getItem('ce.IdPrinterTicket')) : null
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
        }),

        reports() {
            let reports = []
            let index = 0

            // Hoja de atencion
            if (this.atencion.Egreso.TieneEgreso) {
                index++
                reports.push({
                    id: index,
                    name: `Hoja de atención`,
                    // url: `/externa/reportes/${this.atencion.IdAtencion}/formato`,
                    url: `/reporte/formato-ce/${this.atencion.IdAtencion}`,
                    format: 'OFICIO',
                    copies: 1,
                })
            }
            if (this.odontoEvaluacion.id) {
                index++
                reports.push({
                    id: index,
                    name: `Evaluación Odontológica`,
                    url: `/odonto/evaluacion/${this.odontoEvaluacion.id}/formato`,
                    format: 'OFICIO',
                    copies: 1,
                })
            }

            // Fua
            // if(this.atencion.Egreso.TieneEgreso && this.atencion.IdFua ) {
            //     index++
            //     reports.push({
            //         id: index,
            //         name: `Hoja de atención`,
            //         url: `/sis/fuas/${this.atencion.IdFua}/pdf`,
            //     })
            // }

            // Recetas
            if (this.recetasFarm.length) {
                index++
                let report = {
                    id: index,
                    name: `Farmacia (${this.recetasFarm.length})`,
                }

                report.children = this.recetasFarm.map(x => {
                    index++
                    return {
                        id: index,
                        name: `Receta ${x.IdReceta}`,
                        url: `/common/receta-farms/${x.IdReceta}/prescripcion`,
                        format: 'OFICIO',
                        copies: 2,
                    }
                })

                reports.push(report)
            }

            // Apoyo DX
            if (this.recetasServ.length) {
                index++
                let report = {
                    id: index,
                    name: `Apoyo DX (${this.recetasServ.length})`,
                }

                report.children = this.recetasServ.map(x => {
                    index++
                    return {
                        id: index,
                        name: `Solicitud ${x.IdReceta}`,
                        url: `/common/receta-servs/${x.IdReceta}/ticket?session=${this.$user().session_id}`,
                        format: 'TICKET',
                        copies: 1,
                    }
                })

                reports.push(report)
            }

            // Procedimientos
            if (this.solicitudesProcedimientos.length) {
                index++
                let report = {
                    id: index,
                    name: `Procedimientos (${this.solicitudesProcedimientos.length})`,
                }

                report.children = this.solicitudesProcedimientos.map(x => {
                    index++
                    return {
                        id: index,
                        name: `Solicitud ${x.IdSolicitudProc}`,
                        url: `/common/solicitudes-procedimientos/${x.IdSolicitudProc}/ticket?session=${this.$user().session_id}`,
                        format: 'TICKET',
                        copies: 1,
                    }
                })
                reports.push(report)
            }

            // Terapias
            if (this.ordenesTerapias.length) {
                index++
                let report = {
                    id: index,
                    name: `Terapias (${this.ordenesTerapias.length})`,
                }

                report.children = this.ordenesTerapias.map(x => {
                    index++
                    return {
                        id: index,
                        name: `Orden ${x.IdOrdenTerapia}`,
                        url: `/rehabilitacion/ordenes-terapias/${x.IdOrdenTerapia}/hoja-medico`,
                        format: 'OFICIO',
                        copies: 1,
                    }
                })

                reports.push(report)
            }

            // Interconsultas
            if (this.interconsultas.length) {
                index++
                let report = {
                    id: index,
                    name: `Interconsultas (${this.interconsultas.length})`,
                }

                report.children = this.interconsultas.map(x => {
                    index++
                    return {
                        id: index,
                        name: `Solicitud ${x.IdInterconsulta}`,
                        url: `/common/interconsultas/${x.IdInterconsulta}/ticket?session=${this.$user().session_id}`,
                        format: 'TICKET',
                        copies: 1,
                    }
                })

                reports.push(report)
            }
            reports = this.loadPrintErrors(reports)

            return [{
                id: 0,
                name: `Reportes`,
                children: reports,
            }]
        }
    },

    methods: {
        ...mapActions({
            sendToPrintMany: "printer/sendToPrintMany",
        }),
        async onSyncFua(IdFua, Context) {
            try {
                this.synchronizingFua = true
                const params = { Context }
                const { data } = await this.form.get(`/sis/fuas/${IdFua}/sync`, { params })


                if (Context == 'farmacia') {
                    if (data.success) {
                        this.$toast('success', 'Medicamentos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar medicamentos')
                    }
                }

                if (Context == 'procedimientos') {
                    if (data.success) {
                        this.$toast('success', 'Procedimientos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar procedimientos')
                    }
                }

                if (Context == 'diagnosticos') {
                    if (data.success) {
                        this.$toast('success', 'Diagnósticos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar diagnósticos')
                    }
                }

            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
                this.synchronizingFua = false
            }
        },

        openFua() {
            window.open(`/sis/fuas/${this.atencion.IdFua}/pdf`, '_blank')
        },

        async onPrint() {
            if (this.validateForm() == false) return
            try {
                this.printing = true
                this.printResults = []
                const resp = await this.sendToPrintMany(this.form.data())
                let body = await resp.json()
                this.printResults = body
                // const {data} = await this.form.post('/soporte/printers/print')
                // this.printResults = data.data

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al imprimir')
            } finally {
                this.printing = false
            }
        },

        loadPrintErrors(reports) {
            if (this.printResults.length == 0) return reports;
            return reports.map(item => {
                if (item.children && Array.isArray(item.children)) {
                    item.children = this.loadPrintErrors(item.children)
                } else {
                    let host = window.location.origin;
                    let res = this.printResults.find(x => x.file === `${host}${item.url}`);
                    if (res) {
                        item.success = res.success
                        item.error = res.error
                    }
                }
                return item
            });
        },

        validateForm() {
            this.form.clear()

            const hayOficios = this.form.Reportes.filter(x => x.format === 'OFICIO').length > 0

            const hayTickets = this.form.Reportes.filter(x => x.format === 'TICKET').length > 0

            if (hayOficios == 0 && hayTickets == 0) {
                this.form.errors.set('Reportes', 'Debe seleccionar al menos un reporte')
            }

            if (hayOficios) {
                const printerOficio = this.printers.find(x => x.value == this.form.IdPrinterOficio)
                if (printerOficio) {
                    // validar si la impresora esta online
                } else {
                    this.form.errors.set('IdPrinterOficio', 'Debe seleccionar la impresora de oficios')
                }
            }

            if (hayTickets) {
                const printerTicket = this.printers.find(x => x.value == this.form.IdPrinterTicket)
                if (printerTicket) {
                    // validar si la impresora esta online
                } else {
                    this.form.errors.set('IdPrinterTicket', 'Debe seleccionar la impresora de tickets')
                }
            }

            return this.form.errors.any() == false

        },

        openNewTab(item) {
            window.open(item.url, '_blank')
        },
    }
}
</script>
