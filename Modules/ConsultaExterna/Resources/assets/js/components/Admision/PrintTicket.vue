<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- url -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2" auto-grow
                            label="Url"
                            v-model="form.Reportes[0].url"
                            hide-details="auto"
                            :error="form.errors.has('Reportes.0.url')"
                            :error-messages="form.errors.get('Reportes.0.url')"
                            disabled
                        ></v-textarea>
                    </v-col>

                    <!-- IdPrinterTicket -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="printers"
                            label="Impresora"
                            v-model="form.IdPrinterTicket"
                            hide-details="auto"
                            :error="form.errors.has('IdPrinterTicket')"
                            :error-messages="form.errors.get('IdPrinterTicket')"
                            @change="changePrinter"
                        >
                            <template v-slot:item="{item}">
                                <v-list-item-content>
                                    <v-list-item-title>{{item.Nombre}}</v-list-item-title>
                                    <v-list-item-subtitle>{{item.Conexion}}</v-list-item-subtitle>
                                </v-list-item-content>

                                <v-list-item-action>
                                    <v-chip x-small :color="item.Online? 'success': 'error'">
                                        {{ item.OnlineStatus }}
                                    </v-chip>
                                </v-list-item-action>
                            </template>
                        </v-autocomplete>
                    </v-col>

                    <!-- copies -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° Copias"
                            v-model="form.Reportes[0].copies"
                            v-mask="'#'"
                            hide-details="auto"
                            @change="changeCopies"
                            :error="form.errors.has('Reportes.0.copies')"
                            :error-messages="form.errors.get('Reportes.0.copies')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn color="info"
                    @click="onPrint('web')"
                >
                    <v-icon>mdi-web</v-icon>&nbsp;Web
                </v-btn>
                <v-btn color="orange" dark
                    @click="onPrint('direct')"
                    :loading="printing"
                >
                    <v-icon>mdi-lightning-bolt</v-icon>&nbsp;Directa
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState, mapActions } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-printer',
            title: 'IMPRIMIR TICKET',
            apiResource: '/externa/admisiones',
            dialog: false,
            printing: false,

            form: new Form({
                IdAtencion: null,
                IdPrinterTicket: null,

                Reportes: [
                    {
                        id: 0,
                        name: `Ticket de Cita`,
                        url: null,
                        format: 'TICKET',
                        copies: 2,
                    }
                ],
            }),
        }
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
        }),
    },

    methods: {
        ...mapActions({
            sendToPrintMany: "printer/sendToPrintMany",
        }),
        changePrinter() {
            localStorage.setItem('cita.IdPrinterTicket', this.form.IdPrinterTicket)
        },
        changeCopies(value) {
            localStorage.setItem('cita.CopiesTicket', value)
        },

        openCommon(Url, copies = 1) {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.Reportes[0].url = `${Url}?session_id=${this.$user().session_id}`
            this.form.Reportes[0].copies = copies
            if(localStorage.getItem('cita.IdPrinterTicket')) {
                this.form.IdPrinterTicket = parseInt(localStorage.getItem('cita.IdPrinterTicket'))
            }
        },

        open(IdAtencion) {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.Reportes[0].url = `${window.location.protocol}//${window.location.host}/externa/atenciones/${IdAtencion}/ticket?user=${this.$user().IdEmpleado}`
            if(localStorage.getItem('cita.IdPrinterTicket')) {
                this.form.IdPrinterTicket = parseInt(localStorage.getItem('cita.IdPrinterTicket'))
            }
            if (localStorage.getItem('cita.CopiesTicket')) {
                this.form.Reportes[0].copies = parseInt(localStorage.getItem('cita.CopiesTicket'))
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        validateForm() {
            this.form.clear()

            const hayOficios = this.form.Reportes.filter(x => x.format==='OFICIO').length>0

            const hayTickets = this.form.Reportes.filter(x => x.format==='TICKET').length>0

            if( hayOficios==0 && hayTickets==0 ){
                this.form.errors.set('Reportes', 'Debe seleccionar al menos un reporte')
            }

            if( hayOficios ) {
                const printerOficio = this.printers.find(x => x.value==this.form.IdPrinterOficio)
                if(printerOficio) {
                    // validar si la impresora esta online
                }else {
                    this.form.errors.set('IdPrinterOficio', 'Debe seleccionar la impresora de oficios')
                }
            }

            if( hayTickets ) {
                const printerTicket = this.printers.find(x => x.value==this.form.IdPrinterTicket)
                if(printerTicket) {
                    // validar si la impresora esta online
                }else {
                    this.form.errors.set('IdPrinterTicket', 'Debe seleccionar la impresora de tickets')
                }
            }

            return this.form.errors.any()==false

        },

        async onPrint(mode) {
            if(mode=='web') {
                window.open(this.form.Reportes[0].url, '_blank');
                return
            }

            if(mode=='direct') {
                if(this.validateForm()==false) return

                try {
                    this.printing = true
                    // const {data} = await this.form.post('/soporte/printers/print')
                    /*INIT DIRECT PRINT*/
                    const resp = await this.sendToPrintMany(this.form.data())
                    let temp = await resp.json()
                    let data = { data: temp }
                    data.state = temp.some(x => x.success == false) ? false : true
                    data.message = temp[0].error || { message: 'Error al imprimir' }
                    /*END DIRECT PRINT*/


                    if(data.state) {
                        const res = data.data[0] || null
                        if(res) {
                            if(res.success) {
                                this.$toast('success', 'Impresión confirmada')
                                this.close()
                            }else {
                                this.$toast('error', res.message)
                            }
                        }else {
                            this.$toast('error', 'No se pudo confirmar la impresión[0]')
                        }
                    }else {
                        this.$toast('error', data.message)
                    }
                } catch (error) {
                    console.error(error.message)
                    this.$toast('error', 'Error al imprimir')
                } finally {
                    this.printing = false
                }
            }
        },
    }
}
</script>
