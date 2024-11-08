<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="480"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PrintName -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Impresora"
                            v-model="form.PrintName"
                            hide-details="auto"
                            :error="form.errors.has('PrintName')"
                            :error-message="form.errors.get('PrintName')"
                        ></v-text-field>
                    </v-col>
                    <!-- Url -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Url"
                            v-model="form.Url"
                            hide-details="auto"
                            :error="form.errors.has('Url')"
                            :error-message="form.errors.get('Url')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn class="info" dark outlined @click="onPrint()">
                    <v-icon left>mdi-web</v-icon>
                    Online
                </v-btn>
                <v-btn class="info" dark outlined :loading="loading" @click="onPrint(true)">
                    <v-icon left>mdi-server</v-icon>
                    Directa
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-printer',
            title: 'Impresión',
            loading: false,
            dialog: false,
            form: new Form({
                PrintName: null,
                Url: null,
            }),
            message: null,
        }
    },

    methods: {

        open(Url, PrintName=null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.form.PrintName = PrintName
            this.form.Url = Url
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onPrint(directPrinting=false) {

            if(!directPrinting){
                window.open(this.form.Url, '_blank')
                this.close()
                return
            }

            try {
                this.loading = true
                // http://192.168.81.249:88/api/printserver/print
                const{ data } = await this.form.post('/api/printserver/print')
                if(data.printed){
                    this.$toast('success', 'Ficha impresa!')
                    this.close()
                }else{
                    this.$toast('error', 'No se pudo imprimir la ficha')
                }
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
