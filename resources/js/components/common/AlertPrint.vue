<template>
    <v-dialog v-model="config.open" persistent scrollable width="480">
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ config.icon }}</v-icon>
                {{ config.title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PrintName -->
                    <v-col cols="12" v-if="form.PrintName">
                        <v-text-field dense outlined label="Impresora" v-model="form.PrintName" hide-details="auto"
                            :error="form.errors.has('PrintName')" :error-messages="form.errors.get('PrintName')">
                            <template #append>
                                <v-chip x-small :color="printer.Online ? 'success' : 'error'">
                                    {{ printer.OnlineStatus }}
                                </v-chip>
                            </template>
                        </v-text-field>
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
                <v-btn v-if="form.PrintName" class="info" dark outlined :loading="loading" @click="onPrint(true)">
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
            title: 'Impresión',
            loading: false,
            dialog: true,
            form: new Form({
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
        }
    },

    watch: {
        'config.open'(open) {
            if (open) {
                this.clear()
                this.form.PrintName = this.config.printName
                this.form.Url = this.config.url
            } else {
                this.clear()
            }
        },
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

        async onPrint(directPrinting = false) {
            let state = true;

            if (!directPrinting) {
                window.open(this.form.Url, '_blank')
                this.close()
                return true;
            }

            try {
                this.loading = true
                const { data } = await this.form.post('/api/printserver/print')
                // const resp = await this.sendToPrintOne(this.form.data())
                // let data = await resp.json()
                // data.printed = data.success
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
