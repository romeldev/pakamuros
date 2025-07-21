<template>
<v-card outlined>
    <v-tabs dense v-model="tab" dark background-color="#144c6f" class="white--text">
        <v-tab href="#tab-domicilio">Datos domicilio</v-tab>
        <v-tab href="#tab-procedencia">Datos procedencia</v-tab>
        <v-tab href="#tab-nacimiento">Datos nacimiento</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab" class="p-3">
        <!-- domicilio -->
        <v-tab-item value="tab-domicilio">
            <v-row>
                <!-- IdDistritoDomicilio -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Distrito" outlined
                        v-model="form.DistritoDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoDomicilio')"
                        :error-messages="form.errors.get('IdDistritoDomicilio')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Domicilio')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoDomicilio -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Centro poblado" outlined
                        v-model="form.CentroPobladoDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoDomicilio')"
                        :error-messages="form.errors.get('IdCentroPobladoDomicilio')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarCentroPoblado('Domicilio')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdPaisDomicilio -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        label="País" outlined
                        v-model="form.IdPaisDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisDomicilio')"
                        :error-messages="form.errors.get('IdPaisDomicilio')"
                        :readonly="readonly"
                        :clearable="clearable"
                    ></v-autocomplete>
                </v-col>
                <!-- DireccionDomicilio -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Dirección"
                        v-model="form.DireccionDomicilio"
                        hide-details="auto" outlined
                        :error="form.errors.has('DireccionDomicilio')"
                        :error-messages="form.errors.get('DireccionDomicilio')"
                        :readonly="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- procedencia -->
        <v-tab-item value="tab-procedencia">
            <v-row>
                <!-- IdDistritoProcedencia -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Distrito" outlined
                        v-model="form.DistritoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoProcedencia')"
                        :error-messages="form.errors.get('IdDistritoProcedencia')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Procedencia')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoProcedencia -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Centro poblado" outlined
                        v-model="form.CentroPobladoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoProcedencia')"
                        :error-messages="form.errors.get('IdCentroPobladoProcedencia')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarCentroPoblado('Procedencia')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdPaisProcedencia -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        label="País" outlined
                        v-model="form.IdPaisProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisProcedencia')"
                        :error-messages="form.errors.get('IdPaisProcedencia')"
                        :readonly="readonly"
                        :clearable="clearable"
                    ></v-autocomplete>
                </v-col>
                <!-- procedenciaIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-btn small @click="handleIgualDomicilio('Procedencia')" :disabled="readonly">
                        Igual que el domicilio
                    </v-btn>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- nacimiento -->
        <v-tab-item value="tab-nacimiento">
            <v-row>
                <!-- IdDistritoNacimiento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Distrito" outlined
                        v-model="form.DistritoNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoNacimiento')"
                        :error-messages="form.errors.get('IdDistritoNacimiento')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Nacimiento')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoNacimiento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense readonly
                        label="Centro poblado"
                        v-model="form.CentroPobladoNacimiento"
                        hide-details="auto" outlined
                        :error="form.errors.has('IdCentroPobladoNacimiento')"
                        :error-messages="form.errors.get('IdCentroPobladoNacimiento')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarCentroPoblado('Nacimiento')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-text-field>
                </v-col>
                <!-- IdPaisNacimiento -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        label="País" outlined
                        v-model="form.IdPaisNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisNacimiento')"
                        :error-messages="form.errors.get('IdPaisNacimiento')"
                        :readonly="readonly"
                        :clearable="clearable"
                    ></v-autocomplete>
                </v-col>
                <!-- nacimientoIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-btn small @click="handleIgualDomicilio('Nacimiento')" :disabled="readonly">
                        Igual que el domicilio
                    </v-btn>
                </v-col>
            </v-row>
        </v-tab-item>
    </v-tabs-items>

    <BuscarDistrito ref="BuscarDistrito" @select="handleBuscarDistrito" />
    <BuscarCentroPoblado ref="BuscarCentroPoblado" @select="handleBuscarCentroPoblado" />
</v-card>
</template>

<script>
import BuscardorDistrito from './BuscardorDistrito.vue'

export default {
    components: {
        BuscardorDistrito,
    },

    props: {
        form: { type: Object },
        paises: { type: Array, default: () => [] },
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
        return {
            tab: 'tab-domicilio',
            contextBuscarDistrito: null,
            contextBuscarCentroPoblado: null,
        }
    },

    methods: {

        openBuscarDistrito(context) {
            this.contextBuscarDistrito = context
            this.$refs.BuscarDistrito.open()
        },

        handleBuscarDistrito(data) {
            this.form[`IdDistrito${this.contextBuscarDistrito}`] = data.IdDistrito
            this.form[`Distrito${this.contextBuscarDistrito}`] = data.Nombre
        },

        openBuscarCentroPoblado(context) {
            this.contextBuscarCentroPoblado = context
            this.$refs.BuscarCentroPoblado.open(this.form[`IdDistrito${this.contextBuscarCentroPoblado}`])
        },

        handleBuscarCentroPoblado(data) {
            this.form[`IdCentroPoblado${this.contextBuscarCentroPoblado}`] = data.IdCentroPoblado
            this.form[`CentroPoblado${this.contextBuscarCentroPoblado}`] = data.Nombre
        },

        handleIgualDomicilio(context) {
            this.form[`IdPais${context}`] = this.form.IdPaisDomicilio
            this.form[`IdDistrito${context}`] = this.form.IdDistritoDomicilio
            this.form[`Distrito${context}`] = this.form.DistritoDomicilio
            this.form[`IdCentroPoblado${context}`] = this.form.IdCentroPobladoDomicilio
            this.form[`CentroPoblado${context}`] = this.form.CentroPobladoDomicilio
        }
    }
}
</script>

<style>

</style>
