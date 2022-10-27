<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="500"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-radio-group row dense
                            v-model="form.TipoBusqueda"
                            hide-details="auto"
                            :error="form.errors.has('TipoBusqueda')"
                            :error-messages="form.errors.get('TipoBusqueda')"
                            @change="changeTipoBusqueda"
                        >
                            <v-radio
                                label="Por Documento"
                                value="PorDocumento"
                                :error="form.errors.has('PorDocumento')"
                                :error-messages="form.errors.get('PorDocumento')"
                            ></v-radio>
                            <v-radio
                                label="Por Filiacion"
                                value="PorFiliacion"
                                :error="form.errors.has('PorFiliacion')"
                                :error-messages="form.errors.get('PorFiliacion')"
                            ></v-radio>
                        </v-radio-group>
                    </v-col>
                </v-row>

                <v-row v-show="form.TipoBusqueda=='PorDocumento'">
                    <!-- TipoDocumento -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.documentos"
                            label="Doc.Identidad"
                            v-model="form.TipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('TipoDocumento')"
                            :error-messages="form.errors.get('TipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- NroDocumento -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="NroDocumento"
                            v-model="form.NroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')"
                            autofocus
                        ></v-text-field>
                    </v-col>
                </v-row>

                <v-row v-show="form.TipoBusqueda=='PorFiliacion'">
                    <!-- TipoFormato -->
                    <v-col cols="12">
                        <v-select dense
                            :items="meta.formatos"
                            label="TipoFormato"
                            v-model="form.TipoFormato"
                            hide-details="auto"
                            :error="form.errors.has('TipoFormato')"
                            :error-messages="form.errors.get('TipoFormato')"
                        ></v-select>
                    </v-col>
                    
                    <!-- Disa -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense
                            type="search"
                            label="Disa"
                            v-model="form.Disa"
                            hide-details="auto"
                            :error="form.errors.has('Disa')"
                            :error-messages="form.errors.get('Disa')"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>
                    <!-- NroContrato -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense
                            label="NroContrato"
                            v-model="form.NroContrato"
                            hide-details="auto"
                            :error="form.errors.has('NroContrato')"
                            :error-messages="form.errors.get('NroContrato')"
                        ></v-text-field>
                    </v-col>
                    <!-- Correlativo -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense
                            label="Correlativo"
                            v-model="form.Correlativo"
                            hide-details="auto"
                            :error="form.errors.has('Correlativo')"
                            :error-messages="form.errors.get('Correlativo')"
                        ></v-text-field>
                    </v-col>
                </v-row>

                <v-row no-gutters>
                    <v-col cols="12" class="mb-3 d-flex">
                        <v-spacer></v-spacer>
                        <v-btn small color="primary" class="mt-3" @click="getData()">
                            <v-icon left>mdi-magnify</v-icon>
                            Buscar
                        </v-btn>
                    </v-col>

                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-text>
                                datos del afiliado..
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
            icon: 'mdi-card',
            title: 'CONSULTA AFILIADO SIS',
            loading: false,
            dialog: false,
            form: new Form({
                TipoBusqueda: 'PorDocumento', // PorFiliacion
                TipoDocumento: 1, //DNI
                NroDocumento: null,

                TipoFormato: '10-8',
                Disa: null,
                NroContrato: null,
                Correlativo: null,
            }),

            meta: {
                documentos: [],
                formatos: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            filiacion: {},
        }
    },

    mounted() {
        this.openForm()
    },

    methods: {
        changeTipoBusqueda() {
            const TipoBusquedaTmp = this.form.TipoBusqueda
            this.form.reset()
            this.form.clear()
            this.form.TipoBusqueda = TipoBusquedaTmp
        },

        openForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            !this.loadedMeta && this.getMeta()
        },

        closeForm() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultaFiliacionSis'
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getData() {
            try {
                this.form.clear()
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/buscar/consulta-filiacion-sis', {params})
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
