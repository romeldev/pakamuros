<template>
    <v-card width="400" class="mx-auto my-5" outlined>

        <v-card-title>
            {{ title }}
        </v-card-title>
        <v-card-text>

            <v-row>
                <!-- Opcion -->
                <v-col cols="12">
                    <v-select dense outlined
                        :items="tiposOpcion"
                        label="Opcion de busqueda"
                        v-model="form.Opcion"
                        hide-details="auto"
                        :error="form.errors.has('Opcion')"
                        :error-messages="form.errors.get('Opcion')"
                        @change="changeOpcion"
                    ></v-select>
                </v-col>

                <!-- PorDocumento -->
                <v-col cols="12" v-if="form.Opcion==1">
                    <v-row>
                        <!-- TipoDocumento -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="tiposFocumento"
                                label="Tipo de documento"
                                v-model="form.TipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('TipoDocumento')"
                                :error-messages="form.errors.get('TipoDocumento')"
                            ></v-select>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :items="tiposFocumento"
                                label="N° de documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>

                <!-- PorContrato -->
                <v-col cols="12"  v-if="form.Opcion==2">
                    <v-row>
                        <!-- Disa -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Disa"
                                v-model="form.Disa"
                                hide-details="auto"
                                :error="form.errors.has('Disa')"
                                :error-messages="form.errors.get('Disa')"
                            ></v-text-field>
                        </v-col>
                        <!-- TipoFormato -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="TipoFormato"
                                v-model="form.TipoFormato"
                                hide-details="auto"
                                :error="form.errors.has('TipoFormato')"
                                :error-messages="form.errors.get('TipoFormato')"
                            ></v-text-field>
                        </v-col>
                        <!-- NroContrato -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="NroContrato"
                                v-model="form.NroContrato"
                                hide-details="auto"
                                :error="form.errors.has('NroContrato')"
                                :error-messages="form.errors.get('NroContrato')"
                            ></v-text-field>
                        </v-col>
                        <!-- Correlativo -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Correlativo"
                                v-model="form.Correlativo"
                                hide-details="auto"
                                :error="form.errors.has('Correlativo')"
                                :error-messages="form.errors.get('Correlativo')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12">
                    <v-btn class="info" block
                        :loading="loading"
                        @click="getData"
                    >CONSULTAR</v-btn>
                </v-col>

                <v-col cols="12">
                    <pre>{{ filiacion }}</pre>
                </v-col>

            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: null,
            title: 'CONSULTA - SIS',
            loading: false,
            apiResource: '/common/search/consultaSis',

            form: new Form({
                // <intOpcion>2</intOpcion>
                // <strAutorizacion>2082746851346870024</strAutorizacion>
                // <strDni>42275765</strDni>
                // <strTipoDocumento></strTipoDocumento>
                // <strNroDocumento></strNroDocumento>
                // <strDisa>160</strDisa>
                // <strTipoFormato>E</strTipoFormato>
                // <strNroContrato>10468932</strNroContrato>
                // <strCorrelativo></strCorrelativo>

                Opcion: 1,

                TipoDocumento: 1,
                NroDocumento: '72918104',

                Disa: null,
                TipoFormato: null,
                NroContrato: null,
                Correlativo: null,
            }),

            filiacion: null,

            tiposOpcion: [
                { value: 1, text: 'N° documento' },
                { value: 2, text: 'N° contrato' },
            ],

            tiposFocumento: [
                { value: 1, text: 'DNI' },
                { value: 2, text: 'CE' },
            ]
        }
    },

    methods: {
        changeOpcion() {
            this.form.TipoDocumento = 1
            this.form.NroDocumento = null

            this.form.Disa = null
            this.form.TipoFormato = null
            this.form.NroContrato = null
            this.form.Correlativo = null
        },

        async getData() {
            try {
                this.filiacion = null
                this.loading = true
                this.form.clear()
                const {data} = await this.form.submit('post', this.apiResource)

                const res = data.data

                if(res.success){
                    this.filiacion = res.data
                }else {
                    this.$toast('warning', res.message)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>