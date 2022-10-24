<template>
    <v-card outlined>
        <v-tabs v-model="tab">
            <v-tab href="#tab-madre">
                Madre
            </v-tab>
            <v-tab href="#tab-padre">
                Padre
            </v-tab>
        </v-tabs>
        <v-tabs-items v-model="tab" class="p-3">
            <v-tab-item value="tab-madre">
                <v-row>
                    <!-- madreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense
                            :items="documentos"
                            label="Doc.Tipo"
                            v-model="form.madreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('madreTipoDocumento')"
                            :error-messages="form.errors.get('madreTipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- madreDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            type="number"
                            label="Doc.Tipo"
                            v-model="form.madreDocumento"
                            hide-details="auto"
                            :error="form.errors.has('madreDocumento')"
                            :error-messages="form.errors.get('madreDocumento')"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Paterno"
                            v-model="form.madreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoPaterno')"
                            :error-messages="form.errors.get('madreApellidoPaterno')"
                        ></v-text-field>
                    </v-col>
                    <!-- madreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Materno"
                            v-model="form.madreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('madreApellidoMaterno')"
                            :error-messages="form.errors.get('madreApellidoMaterno')"
                        ></v-text-field>
                    </v-col>
                    <!-- madrePrimerNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Primer Nombre"
                            v-model="form.madrePrimerNombre"
                            hide-details="auto"
                            :error="form.errors.has('madrePrimerNombre')"
                            :error-messages="form.errors.get('madrePrimerNombre')"
                        ></v-text-field>
                    </v-col>
                    <!-- madreSegundoNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Segundo Nombre"
                            v-model="form.madreSegundoNombre"
                            hide-details="auto"
                            :error="form.errors.has('madreSegundoNombre')"
                            :error-messages="form.errors.get('madreSegundoNombre')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-padre">
                <v-row>
                    <!-- padreTipoDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense
                            :items="documentos"
                            label="Doc.Tipo"
                            v-model="form.padreTipoDocumento"
                            hide-details="auto"
                            :error="form.errors.has('padreTipoDocumento')"
                            :error-messages="form.errors.get('padreTipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- padreDocumento -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            type="number"
                            label="Doc.Tipo"
                            v-model="form.padreDocumento"
                            hide-details="auto"
                            :error="form.errors.has('padreDocumento')"
                            :error-messages="form.errors.get('padreDocumento')"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoPaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Paterno"
                            v-model="form.padreApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoPaterno')"
                            :error-messages="form.errors.get('padreApellidoPaterno')"
                        ></v-text-field>
                    </v-col>
                    <!-- padreApellidoMaterno -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Ap. Materno"
                            v-model="form.padreApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('padreApellidoMaterno')"
                            :error-messages="form.errors.get('padreApellidoMaterno')"
                        ></v-text-field>
                    </v-col>
                    <!-- padrePrimerNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Primer Nombre"
                            v-model="form.padrePrimerNombre"
                            hide-details="auto"
                            :error="form.errors.has('padrePrimerNombre')"
                            :error-messages="form.errors.get('padrePrimerNombre')"
                        ></v-text-field>
                    </v-col>
                    <!-- padreSegundoNombre -->
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense
                            label="Segundo Nombre"
                            v-model="form.padreSegundoNombre"
                            hide-details="auto"
                            :error="form.errors.has('padreSegundoNombre')"
                            :error-messages="form.errors.get('padreSegundoNombre')"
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
    },

    data() {
        return{
            tab: 'tab-madre',
        }
    }
}
</script>

<style>

</style>
