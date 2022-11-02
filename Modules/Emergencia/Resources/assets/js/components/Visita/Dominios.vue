<template>
    <v-card outlined height="360">
        <v-tabs
            v-model="tab"
            background-color="primary"
            dark
            show-arrows
        >
            <v-tab
                v-for="(dominio, key) in form.dominios"
                :key="key"
            >
                {{ dominio.CodDominio }}
            </v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item
                v-for="(dominio, key) in form.dominios"
                :key="key"
            >
                <v-card flat>
                    <v-card-subtitle>
                        {{ dominio.DominioTexto }}
                    </v-card-subtitle>
                    <v-card-text>
                        <v-row>
                            <v-col cols="12" sm="6"
                                v-for="(variable, key) in dominio.catalogo_variables"
                                :key="key"
                            >
                                <v-text-field dense outlined v-if="variable.Tipo=='ValorTexto'"
                                    :label="variable.Texto"
                                    v-model="variable.Valor"
                                    hide-details="auto"
                                    :error="form.errors.has(`catalogo_variable.${variable.IdVariable}`)"
                                    :error-messages="form.errors.get(`catalogo_variable.${variable.IdVariable}`)"
                                ></v-text-field>

                                <v-text-field dense outlined v-else-if="variable.Tipo=='ValorDouble' || variable.Tipo=='ValorEntero'"
                                    type="number"
                                    :label="variable.Texto"
                                    v-model="variable.Valor"
                                    hide-details="auto"
                                    :error="form.errors.has(`catalogo_variable.${variable.IdVariable}`)"
                                    :error-messages="form.errors.get(`catalogo_variable.${variable.IdVariable}`)"
                                ></v-text-field>

                                <v-checkbox dense  v-else-if="variable.Tipo=='ValorCheck'"
                                    :label="variable.Texto +` - ${variable.TextoTooltip}`"
                                    v-model="variable.Valor"
                                    hide-details="auto"
                                    :error="form.errors.has(`catalogo_variable.${variable.IdVariable}`)"
                                    :error-messages="form.errors.get(`catalogo_variable.${variable.IdVariable}`)"
                                ></v-checkbox>

                                <v-select dense outlined v-else-if="variable.Tipo=='ValorCombo' || variable.Tipo=='ValorMultiple'"
                                    :items="variable.valores_combo"
                                    item-value="IdValorCombo"
                                    item-text="ComboTexto"
                                    :multiple="variable.Tipo=='ValorMultiple'"
                                    type="number"
                                    :label="variable.Texto"
                                    v-model="variable.Valor"
                                    hide-details="auto"
                                    :error="form.errors.has(`catalogo_variable.${variable.IdVariable}`)"
                                    :error-messages="form.errors.get(`catalogo_variable.${variable.IdVariable}`)"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-card-text>
                </v-card>
            </v-tab-item>
        </v-tabs-items>
    </v-card>
</template>

<script>
export default {
    props: {
        dominios: { type: Array, default: () => [] },
        form: { type: Object },
    },

    data() {
        return {
            tab: null,
            

        }
    },
}
</script>

<style>

</style>
