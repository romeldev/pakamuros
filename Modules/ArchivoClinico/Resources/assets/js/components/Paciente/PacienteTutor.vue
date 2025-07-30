<template>
    <v-card outlined>
        <v-tabs v-model="tab" dark background-color="#144c6f" class="white--text">
            <v-tab href="#tab-madre">
                Madre
            </v-tab>
            <v-tab href="#tab-padre">
                Padre
            </v-tab>
            <v-tab href="#tab-representante">
                Representante Legal
            </v-tab>
        </v-tabs>
        <v-tabs-items v-model="tab" class="p-3">
            <v-tab-item value="tab-madre">
                <v-row>
                    <!-- madreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense
                            :items="documentos" outlined
                            :label="`Tipo Documento`"
                            v-model="form.madreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('madreTipoDocumento')"
                            :error-messages="form.errors.get('madreTipoDocumento')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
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
                            @keypress="onlyNumber($event)"
                            :readonly="readonly"
                            :disabled="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Apellido Paterno"
                            v-model="form.madreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoPaterno')"
                            :error-messages="form.errors.get('madreApellidoPaterno')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Apellido Materno"
                            v-model="form.madreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoMaterno')"
                            :error-messages="form.errors.get('madreApellidoMaterno')"
                            :readonly="readonly"
                            :clearable="clearable"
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
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- madreSegundoNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Segundo Nombre"
                            v-model="form.madreSegundoNombre"
                            hide-details="auto"
                            :error="form.errors.has('madreSegundoNombre')"
                            :error-messages="form.errors.get('madreSegundoNombre')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-padre">
                <v-row>
                    <!-- padreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense outlined
                            :items="documentos"
                            label="Tipo Documento"
                            v-model="form.padreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('padreTipoDocumento')"
                            :error-messages="form.errors.get('padreTipoDocumento')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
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
                            @keypress="onlyNumber($event)"
                            :readonly="readonly"
                            :disabled="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Apellido Paterno"
                            v-model="form.padreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoPaterno')"
                            :error-messages="form.errors.get('padreApellidoPaterno')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Apellido Materno"
                            v-model="form.padreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoMaterno')"
                            :error-messages="form.errors.get('padreApellidoMaterno')"
                            :readonly="readonly"
                            :clearable="clearable"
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
                            :readonly="readonly"
                            :clearable="clearable"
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
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-representante">
                <v-row>

                    <v-col cols="12" sm="6" md="4">
                        <v-select dense
                            :items="documentos"
                            label="Doc.Tipo"
                            v-model="form.representanteTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('representanteTipoDocumento')"
                            :error-messages="form.errors.get('representanteTipoDocumento')"
                        ></v-select>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            type="number"
                            label="N° Documento"
                            v-model="form.representanteDocumento"
                            hide-details="auto"
                            :error="form.errors.has('representanteDocumento')"
                            :error-messages="form.errors.get('representanteDocumento')"
                            :loading="loadingPersona=='representante'"
                            :append-icon="canSearch('representante')? 'mdi-magnify': ''"
                            @click:append="buscarPersona('representante')"
                            @keyup.enter="buscarPersona('representante')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Paterno"
                            v-model="form.representanteApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('representanteApellidoPaterno')"
                            :error-messages="form.errors.get('representanteApellidoPaterno')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Materno"
                            v-model="form.representanteApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('representanteApellidoMaterno')"
                            :error-messages="form.errors.get('representanteApellidoMaterno')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Primer Nombre"
                            v-model="form.representantePrimerNombre"
                            hide-details="auto"
                            :error="form.errors.has('representantePrimerNombre')"
                            :error-messages="form.errors.get('representantePrimerNombre')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Segundo Nombre"
                            v-model="form.representanteSegundoNombre"
                            hide-details="auto"
                            :error="form.errors.has('representanteSegundoNombre')"
                            :error-messages="form.errors.get('representanteSegundoNombre')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
        </v-tabs-items>
    </v-card>
</template>

<script>
import { readonly } from 'vue';

export default {
    props: {
        form: { type: Object },
        documentos: { type: Array, default: () => [] },
        readonly: {
            type: Boolean,
            default: false
        }, // Prop para manejar el estado
        clearable: {
            type: Boolean,
            default: false
        }, // Prop para manejar el estado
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
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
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
