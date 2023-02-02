<template>
    <v-dialog
        v-model="config.open"
        persistent
        scrollable
        width="480"
    >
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
                <!-- <pre>{{config}}</pre> -->
                <v-row>
                    <!-- PrintName -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Impresora"
                            v-model="form.PrintName"
                            hide-details="auto"
                            :error="form.errors.has('PrintName')"
                            :error-messages="form.errors.get('PrintName')"
                        ></v-text-field>
                    </v-col>
                    <!-- Url -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Url"
                            v-model="form.Url"
                            hide-details="auto"
                            :errors="form.errors.has('Url')"
                            :error-messages="form.errors.get('Url')"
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
        }),
    },

    watch:{
        'config.open'(open){
            if(open){
                this.form.clear()
                this.form.reset()
                this.form.PrintName = this.config.printName
                this.form.Url = this.config.url
            }else {
                this.form.clear()
                this.form.reset()
            }
        },
    },

    methods: {
        ...mapActions({
            close: 'printserver/close',
        }),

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