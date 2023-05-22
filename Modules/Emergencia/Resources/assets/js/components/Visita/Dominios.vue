<template>
    <!-- <v-card outlined height="360"> -->
    <v-card outlined>
        <v-tabs
            v-model="tab"
            background-color="primary"
            dark
            show-arrows
        >
            <v-tab
                v-for="(dominio, key) in dominios"
                :key="key"
            >
                {{ dominio.CodDominio }}
            </v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item
                v-for="(dominio, key) in dominios"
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
                                <!-- {{ `var-${variable.IdVariable}: ` }} {{ form.Variables[`var-${variable.IdVariable}`] }} -->
                                <!-- configuracion estatica solo para Presion ya que es el unico que TieneFormatMask=true -->
                                <template v-if="variable.TieneFormatoMask">
                                    <SimpleMask
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        :label="variable.Texto"
                                        v-bind:properties="{
                                            readonly: false,
                                            outlined: true,
                                            dense: true,
                                            error: form.errors.has(`Variables.var-${variable.IdVariable}`),
                                            errorMessages: form.errors.get(`Variables.var-${variable.IdVariable}`)
                                        }"
                                        v-bind:options="{
                                            humanMask: '###/###',
                                            machineMask: '######',
                                            empty: null,
                                            applyAfter: false,
                                            alphanumeric: true,
                                            lowerCase: false,
                                        }"
                                    />
                                </template>

                                <template v-else>
                                    <v-text-field dense outlined v-if="variable.Tipo=='ValorTexto'"
                                        :label="variable.Texto"
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        hide-details="auto"
                                        :error="form.errors.has(`Variables.var-${variable.IdVariable}`)"
                                        :error-messages="form.errors.get(`Variables.var-${variable.IdVariable}`)"
                                    ></v-text-field>

                                    <v-text-field dense outlined v-else-if="variable.Tipo=='ValorDouble' || variable.Tipo=='ValorEntero'"
                                        type="number"
                                        :label="variable.Texto"
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        hide-details="auto"
                                        :error="form.errors.has(`Variables.var-${variable.IdVariable}`)"
                                        :error-messages="form.errors.get(`Variables.var-${variable.IdVariable}`)"
                                    ></v-text-field>

                                    <v-checkbox dense  v-else-if="variable.Tipo=='ValorCheck'"
                                        :label="variable.Texto +` - ${variable.TextoTooltip}`"
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        hide-details="auto"
                                        :error="form.errors.has(`Variables.var-${variable.IdVariable}`)"
                                        :error-messages="form.errors.get(`Variables.var-${variable.IdVariable}`)"
                                    ></v-checkbox>

                                    <v-select dense outlined v-else-if="variable.Tipo=='ValorCombo'"
                                        :items="variable.valores_combo"
                                        item-value="IdValorCombo"
                                        item-text="ComboTexto"
                                        type="number"
                                        :label="variable.Texto"
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        hide-details="auto"
                                        :error="form.errors.has(`Variables.var-${variable.IdVariable}`)"
                                        :error-messages="form.errors.get(`Variables.var-${variable.IdVariable}`)"
                                    ></v-select>

                                    <v-select dense outlined v-else-if="variable.Tipo=='ValorMultiple'"
                                        :items="variable.valores_combo"
                                        item-value="IdValorCombo"
                                        item-text="ComboTexto"
                                        :multiple="variable.Tipo=='ValorMultiple'"
                                        type="number"
                                        :label="variable.Texto"
                                        v-model="form.Variables[`var-${variable.IdVariable}`]"
                                        hide-details="auto"
                                        :error="form.errors.has(`Variables.var-${variable.IdVariable}`)"
                                        :error-messages="form.errors.get(`Variables.var-${variable.IdVariable}`)"
                                    ></v-select>
                                </template>
                            </v-col>
                        </v-row>
                    </v-card-text>
                </v-card>
            </v-tab-item>
        </v-tabs-items>
    </v-card>
</template>

<script>
import SimpleMask from "@/components/common/SimpleMask.vue";

export default {
    props: {
        dominios: { type: Array, default: () => [] },
        form: { type: Object },
    },

    components: {
        "SimpleMask": SimpleMask,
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
