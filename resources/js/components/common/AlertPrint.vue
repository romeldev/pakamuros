<template>
    <v-dialog v-model="config.open" persistent scrollable width="480">
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ config.icon }}</v-icon>
                {{ config.title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PrintName -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined :items="printers" label="Impresora"
                            v-model="form.IdPrinterTicket" hide-details="auto"
                            :error="form.errors.has('IdPrinterTicket')"
                            :error-messages="form.errors.get('IdPrinterTicket')" @change="changePrinter">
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
                        <!-- <v-text-field dense outlined label="Impresora" v-model="form.PrintName" hide-details="auto"
                            :error="form.errors.has('PrintName')" :error-messages="form.errors.get('PrintName')">
                            <template #append>
                                <v-chip x-small :color="printer.Online ? 'success' : 'error'">
                                    {{ printer.OnlineStatus }}
                                </v-chip>
                            </template>
                        </v-text-field> -->
                    </v-col>
                    <!-- Url -->
                    <v-col cols="12">
                        <v-text-field dense outlined readonly label="Url" v-model="form.Url" hide-details="auto"
                            :errors="form.errors.has('Url')" :error-messages="form.errors.get('Url')">
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn class="info" dark outlined @click="onPrint()">
                    <v-icon left>mdi-web</v-icon>
                    Online
                </v-btn>
                <v-btn :disabled="isNull(form.PrintName)" color="primary" outlined :loading="loading"
                    @click="onPrint(true)">
                    <v-icon left>mdi-server</v-icon>
                    Directa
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
            title: 'IMPRESIÓN',
            loading: false,
            dialog: true,
            form: new Form({
                IdPrinterTicket: null,
                PrintName: null,
                Url: null,
            }),
        }
    },

    computed: {
        ...mapState({
            config: state => state.printserver.config,
            printers: state => state.printer.printers,
        }),
        printer() {
            return this.printers.find(p => p.Nombre === this.form.PrintName) ?? {}
        },
    },

    watch: {
        'config.open'(open) {
            if (open) {
                this.clear()
                let printer = this.printers.find(p => p.Nombre === this.config.printName)
                let printerStorage = this.printerStorage()
                let id = localStorage.getItem('printserver.Id')
                if (printer && this.isNull(id)) {
                    this.form.PrintName = printer.Nombre
                    this.form.IdPrinterTicket = printer.IdImpresora
                }
                if (printerStorage) {
                    this.form.PrintName = printerStorage.Nombre
                    this.form.IdPrinterTicket = printerStorage.IdImpresora
                }
                this.form.Url = this.config.url
            } else {
                this.clear()
            }
        },
        'form.IdPrinterTicket'(value) {
            let printer = this.printers.find(p => p.IdImpresora === value)
            if (printer) {
                this.form.PrintName = printer.Nombre
                this.form.IdPrinterTicket = printer.IdImpresora
            }
        }
    },

    methods: {
        ...mapActions({
            close: 'printserver/close',
            sendToPrintOne: "printer/sendToPrintOne",
        }),

        clear() {
            this.form.clear()
            this.form.reset()
        },
        changePrinter() {
            localStorage.setItem('printserver.Id', this.form.IdPrinterTicket)
        },
        printerStorage() {
            let id = localStorage.getItem('printserver.Id')
            if (this.isNull(id)) return null
            let printer = this.printers.find(p => p.IdImpresora == id)
            return printer
        },

        async onPrint(directPrinting = false) {
            let state = true;

            if (!directPrinting) {
                window.open(this.form.Url, '_blank')
                this.close()
                return true;
            }

            try {
                this.loading = true
                // const { data } = await this.form.post('/api/printserver/print')
                const resp = await this.sendToPrintOne(this.form.data())
                let data = await resp.json()
                data.printed = data.success
                if (data.printed) {
                    this.$toast('success', 'Ficha impresa!')
                    this.close()
                } else {
                    state = false;
                    this.$toast('error', 'No se pudo imprimir la ficha')
                }
            } catch (error) {
                this.$store.dispatch('SHOW_ERROR', error);
                state = false;
                //this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
            return state;
        },

        async directPrinting(data) {
            try {
                this.clear()
                let itemPrinter = this.printers.find(p => p.Nombre === data.printName);
                if (!itemPrinter?.Online) {
                    this.$store.dispatch('printserver/open', data)
                    return false;
                }
                this.form.PrintName = data.printName
                this.form.Url = data.url
                let res = await this.onPrint(true)
                this.clear()
                if (!res) {
                    this.$store.dispatch('printserver/open', data)
                }
                return res
            } catch (error) {
                this.clear()
                this.$store.dispatch('printserver/open', data)
                return false
            }
        }
    }
}
</script>

<style></style>
