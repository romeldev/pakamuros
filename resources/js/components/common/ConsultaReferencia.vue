<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="600"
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
            <v-card-text class="pt-1">
                <v-row>
                    <!-- TipoConsulta -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.tiposConsulta"
                            label="Tipo Consulta"
                            v-model="form.TipoConsulta"
                            hide-details="auto"
                            :error="form.errors.has('TipoConsulta')"
                            :error-messages="form.errors.get('TipoConsulta')"
                        ></v-select>
                    </v-col>
                    <!-- IdTipoDocumento -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="meta.tiposDocumento"
                            label="Tipo.Doc."
                            v-model="form.IdTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDocumento')"
                            :error-messages="form.errors.get('IdTipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- NumeroDocumento -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            :items="meta.tiposConsulta"
                            label="N° Documento"
                            v-model="form.NumeroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('NumeroDocumento')"
                            :error-messages="form.errors.get('NumeroDocumento')"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoEstab -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            :items="meta.CodigoEstab"
                            label="Codigo EESS"
                            v-model="form.CodigoEstab"
                            hide-details="auto"
                            :error="form.errors.has('CodigoEstab')"
                            :error-messages="form.errors.get('CodigoEstab')"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoEstab -->
                    <v-col cols="12" class="text-right">
                        <v-btn class="primary" @click="getData()" :loading="loading">Buscar</v-btn>
                    </v-col>
                    <v-col cols="12" v-if="data">
                        <v-card outlined color="purple lighten-4" >
                            <v-card-text>
                                <pre>{{  data }}</pre>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-magnify',
            title: 'Consultar Referencia',
            apiResource: '/referencia/consultar',
            apiCommon: '/referencia/common?service=getMetaConsultaReferenciaForm',
            loading: false,
            dialog: false,
            form: new Form({
                TipoConsulta: 'consultaReferenciaPaciente',
                IdTipoDocumento: 1,
                NumeroDocumento: '77037878', //demo
                CodigoEstab: '06214', //demo
            }),

            meta: {
                tiposConsulta: [],
                tiposDocumento: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            data: null,
        }
    },


    methods: {
        async open() {
            this.dialog = true

            if(!this.loadedMeta) await this.getMeta()

        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.data = null
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get(this.apiResource, {params})

                const res = data.data

                if(res.codRespuesta==='0000'){
                    this.data = res.referencia
                }else {
                    this.$toast('error', `Error (${res.codRespuesta})`)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const {data} = await this.form.get(this.apiCommon)
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

    }
}
</script>

<style>

</style>
