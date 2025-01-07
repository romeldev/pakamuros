<template>
    <v-row>
        <!-- DATOS HISTORIA -->
        <v-col cols="12" sm="8">
            <v-card outlined>
                <v-card-subtitle class="mb-3">VÍNCULO DEL PACIENTE</v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <!-- IdDocIdentidad -->
                        <v-col cols="12" sm="6">
                            <v-select dense
                                :items="documentos"
                                label="Doc.Tipo"
                                v-model="form.IdDocIdentidad"
                                hide-details="auto"
                                :error="form.errors.has('IdDocIdentidad')"
                                :error-messages="form.errors.get('IdDocIdentidad')"
                            ></v-select>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                append-icon="mdi-magnify"
                                @click:append="searchPaciente()"
                                @keyup.enter="searchPaciente()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                label="Numero"
                                v-model="form.NroHistoriaClinica"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoriaClinica')"
                                :error-messages="form.errors.get('NroHistoriaClinica')"
                            ></v-text-field>
                        </v-col>
                        <!-- FechaCreacion -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                type="date"
                                label="Fecha creacion"
                                v-model="form.FechaCreacion"
                                hide-details="auto"
                                :error="form.errors.has('FechaCreacion')"
                                :error-messages="form.errors.get('FechaCreacion')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        documentos: { type: Array, default: () => [] },
    },

    data() {
        return{
            tab: 'tab-madre',

            loadingPersona: null,
        }
    },

    methods: {
        canSearch(context) {
            return [1,2,3,4,11].includes(this.form[`${context}TipoDocumento`])
        },

        async buscarPersona(context) {
            try {

                this.form[`${context}ApellidoPaterno`] = null
                this.form[`${context}ApellidoMaterno`] = null
                this.form[`${context}PrimerNombre`] = null
                this.form[`${context}SegundoNombre`] = null

                this.loadingPersona = context
                const params = {
                    IdDocIdentidad: this.form[`${context}TipoDocumento`],
                    NroDocumento: this.form[`${context}Documento`],
                }
                const { data } = await axios.get(`/buscar/identidad`, {params})

                const identidad = data.data

                // this.form[`${context}TipoDocumento`] =  identidad.IdDocIdentidad
                // this.form[`${context}Documento`] =  identidad.NroDocumento
                this.form[`${context}ApellidoPaterno`] = identidad.ApellidoPaterno
                this.form[`${context}ApellidoMaterno`] = identidad.ApellidoMaterno
                this.form[`${context}PrimerNombre`] = identidad.PrimerNombre
                this.form[`${context}SegundoNombre`] = identidad.SegundoNombre

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo buscar la persona')
            } finally {
                this.loadingPersona = null
            }
        },
    }
}
</script>

<style>

</style>
