<template>
    <v-card outlined>
        <v-tabs dense v-model="tab" dark background-color="#144c6f" class="white--text">
            <v-tab href="#tab-madre">
                Madre
            </v-tab>
            <v-tab href="#tab-padre">
                Padre
            </v-tab>
        </v-tabs>
        <v-tabs-items v-model="tab" class="p-3">
            <v-tab-item value="tab-madre">
                <v-row dense>
                    <!-- madreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="documentos"
                            :label="`Tipo Documento`"
                            v-model="form.madreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('madreTipoDocumento')"
                            :error-messages="form.errors.get('madreTipoDocumento')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- madreDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            type="number" outlined
                            label="N° Documento"
                            v-model="form.madreDocumento"
                            hide-details="auto"
                            :error="form.errors.has('madreDocumento')"
                            :error-messages="form.errors.get('madreDocumento')"
                            :loading="loadingPersona=='madre'"
                            :append-icon="canSearch('madre')? 'mdi-magnify': ''"
                            @click:append="buscarPersona('madre')"
                            @keyup.enter="buscarPersona('madre')"
                            :clearable="clearable"
                            :disabled="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Ap. Paterno"
                            v-model="form.madreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoPaterno')"
                            :error-messages="form.errors.get('madreApellidoPaterno')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Ap. Materno"
                            v-model="form.madreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoMaterno')"
                            :error-messages="form.errors.get('madreApellidoMaterno')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- madrePrimerNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Primer Nombre"
                            v-model="form.madrePrimerNombre"
                            hide-details="auto"
                            :error="form.errors.has('madrePrimerNombre')"
                            :error-messages="form.errors.get('madrePrimerNombre')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- madreSegundoNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Segundo Nombre"
                            v-model="form.madreSegundoNombre"
                            hide-details="auto" outlined
                            :error="form.errors.has('madreSegundoNombre')"
                            :error-messages="form.errors.get('madreSegundoNombre')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-padre">
                <v-row>
                    <!-- padreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="documentos"
                            label="Tipo Documento"
                            v-model="form.padreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('padreTipoDocumento')"
                            :error-messages="form.errors.get('padreTipoDocumento')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- padreDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            type="number" outlined
                            label="N° Documento"
                            v-model="form.padreDocumento"
                            hide-details="auto"
                            :error="form.errors.has('padreDocumento')"
                            :error-messages="form.errors.get('padreDocumento')"
                            :loading="loadingPersona=='padre'"
                            :append-icon="canSearch('padre')? 'mdi-magnify': ''"
                            @click:append="buscarPersona('padre')"
                            @keyup.enter="buscarPersona('padre')"
                            :clearable="clearable"
                            :disabled="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Ap. Paterno"
                            v-model="form.padreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoPaterno')"
                            :error-messages="form.errors.get('padreApellidoPaterno')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Ap. Materno"
                            v-model="form.padreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoMaterno')"
                            :error-messages="form.errors.get('padreApellidoMaterno')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- padrePrimerNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Primer Nombre"
                            v-model="form.padrePrimerNombre"
                            hide-details="auto"
                            :error="form.errors.has('padrePrimerNombre')"
                            :error-messages="form.errors.get('padrePrimerNombre')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- padreSegundoNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Segundo Nombre"
                            v-model="form.padreSegundoNombre"
                            hide-details="auto"
                            :error="form.errors.has('padreSegundoNombre')"
                            :error-messages="form.errors.get('padreSegundoNombre')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
        </v-tabs-items>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        documentos: { type: Array, default: () => [] },
        readonly: { type: Boolean, default: false, },
        clearable: { type: Boolean, default: false, },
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
