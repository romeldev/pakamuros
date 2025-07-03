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
            <v-row dense>
                <!-- IdDistritoDomicilio -->
                <v-col cols="12" sm="6">

                    <BuscardorDistrito
                        v-show="showBuscadorDistritoDomicilio"
                        ref="buscadorDistritoDomicilio"
                        @change="handleBuscadorDistrito($event, 'Domicilio')"
                    />

                    <v-text-field dense
                        v-show="!showBuscadorDistritoDomicilio"
                        :label="`Distrito ${form.IdDistritoDomicilio||''}`"
                        v-model="form.DistritoDomicilio"
                        hide-details="auto" outlined
                        :error="form.errors.has('IdDistritoDomicilio')"
                        :error-messages="form.errors.get('IdDistritoDomicilio')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoDomicilio? 'mdi-close': ''"
                        @keyup.enter="openBuscarDistrito('Domicilio')"
                        @click:append="openBuscarDistrito('Domicilio')"
                        @click:prepend-inner="clearDistrito('Domicilio')"
                        :disabled="readonly"
                    ></v-text-field>

                </v-col>
                <!-- IdCentroPobladoDomicilio -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="centrosPobladosDomicilio"
                        item-value="IdCentroPoblado"
                        item-text="Nombre" outlined
                        :label="`Centro Poblado ${form.IdCentroPobladoDomicilio||''}`"
                        v-model="form.IdCentroPobladoDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoDomicilio')"
                        :error-messages="form.errors.get('IdCentroPobladoDomicilio')"
                        :loading="loadingCP.Domicilio"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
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
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- DireccionDomicilio -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Dirección" outlined
                        v-model="form.DireccionDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('DireccionDomicilio')"
                        :error-messages="form.errors.get('DireccionDomicilio')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- procedencia -->
        <v-tab-item value="tab-procedencia">
            <v-row dense>
                <!-- IdDistritoProcedencia -->
                <v-col cols="12" sm="6">
                    <buscardor-distrito
                        v-if="showBuscadorDistritoProcedencia"
                        ref="buscadorDistritoProcedencia"
                        @change="handleBuscadorDistrito($event, 'Procedencia')"
                    />

                    <v-text-field dense
                        v-else outlined
                        :label="`Distritos ${form.IdDistritoProcedencia||''}`"
                        v-model="form.DistritoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoProcedencia')"
                        :error-messages="form.errors.get('IdDistritoProcedencia')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoProcedencia? 'mdi-close': ''"
                        @keyup.enter="openBuscarDistrito('Procedencia')"
                        @click:append="openBuscarDistrito('Procedencia')"
                        @click:prepend-inner="clearDistrito('Procedencia')"
                        :disabled="readonly"
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoProcedencia -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="centrosPobladosProcedencia"
                        item-value="IdCentroPoblado"
                        item-text="Nombre" outlined
                        :label="`Centro Poblado ${form.IdCentroPobladoProcedencia||''}`"
                        v-model="form.IdCentroPobladoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoProcedencia')"
                        :error-messages="form.errors.get('IdCentroPobladoProcedencia')"
                        :loading="loadingCP.Procedencia"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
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
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- procedenciaIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-checkbox dense
                        label="Igual que el domicilio"
                        v-model="procedenciaIgualQueDomicilio"
                        hide-details="auto"
                        @change="handleIgualDomicilio($event, 'Procedencia')"
                        :readonly="readonly"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- nacimiento -->
        <v-tab-item value="tab-nacimiento">
            <v-row dense>
                <!-- IdDistritoNacimiento -->
                <v-col cols="12" sm="6">
                    <buscardor-distrito
                        v-if="showBuscadorDistritoNacimiento"
                        ref="buscadorDistritoNacimiento"
                        @change="handleBuscadorDistrito($event, 'Nacimiento')"
                    />

                    <v-text-field dense
                        v-else outlined
                        :label="`Distritos ${form.IdDistritoNacimiento||''}`"
                        v-model="form.DistritoNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoNacimiento')"
                        :error-messages="form.errors.get('IdDistritoNacimiento')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoNacimiento? 'mdi-close': ''"
                        @keyup.enter="openBuscarDistrito('Nacimiento')"
                        @click:append="openBuscarDistrito('Nacimiento')"
                        @click:prepend-inner="clearDistrito('Nacimiento')"
                        :disabled="readonly"
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoNacimiento -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined
                        item-value="IdCentroPoblado"
                        item-text="Nombre"
                        :items="centrosPobladosNacimiento"
                        :label="`Centro Poblado ${form.IdCentroPobladoNacimiento||''}`"
                        v-model="form.IdCentroPobladoNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoNacimiento')"
                        :error-messages="form.errors.get('IdCentroPobladoNacimiento')"
                        :loading="loadingCP.Nacimiento"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- IdPaisNacimiento -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        label="País" outlined
                        v-model="form.IdPaisProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisProcedencia')"
                        :error-messages="form.errors.get('IdPaisProcedencia')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- nacimientoIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-checkbox dense
                        label="Igual que el domicilio"
                        v-model="nacimientoIgualQueDomicilio"
                        hide-details="auto"
                        @change="handleIgualDomicilio($event, 'Nacimiento')"
                        :readonly="readonly"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-tab-item>
    </v-tabs-items>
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
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            tab: 'tab-domicilio',

            centrosPobladosDomicilio: [],
            centrosPobladosProcedencia: [],
            centrosPobladosNacimiento: [],

            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            showBuscadorDistritoDomicilio: false,
            showBuscadorDistritoProcedencia: false,
            showBuscadorDistritoNacimiento: false,

            loadingCP: {
                Domicilio: false,
                Procedencia: false,
                Nacimiento: false,
            }
        }
    },

    methods: {

        openBuscarDistrito(context) {
            this[`showBuscadorDistrito${context}`]=true
            this.$nextTick(() => {
                this.$refs[`buscadorDistrito${context}`].$refs.autocomplete2.focus()
            })
        },

        clearDistrito(context){
            this.form[`IdDistrito${context}`] = null
            this.form[`Distrito${context}`] = null
            this.form[`IdCentroPoblado${context}`] = null
            this[`centrosPoblados${context}`] = []
        },

        handleIgualDomicilio(value, context){
            if(value==true){
                this.form[`IdPais${context}`] = this.form.IdPaisDomicilio
                this.form[`IdDistrito${context}`] = this.form.IdDistritoDomicilio
                this.form[`IdCentroPoblado${context}`] = this.form.IdCentroPobladoDomicilio
                this.form[`Distrito${context}`] = this.form.DistritoDomicilio
                this[`centrosPoblados${context}`] = this.centrosPobladosDomicilio
            }else {
                this.form[`IdPais${context}`] = 166
                this.form[`IdDistrito${context}`] = null
                this.form[`IdCentroPoblado${context}`] = null
                this.form[`Distrito${context}`] = null
                this[`centrosPoblados${context}`] = []
            }
        },

        async autoloadCP() {
            if( this.form.IdDistritoDomicilio ) {
                this.centrosPobladosDomicilio = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoDomicilio)
            }

            if( this.form.IdDistritoProcedencia ) {
                this.centrosPobladosProcedencia = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoProcedencia)
            }

            if( this.form.IdDistritoNacimiento ) {
                this.centrosPobladosNacimiento = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoNacimiento)
            }
        },

        async getCentrosPobladosPorDistrito(IdDistrito) {
            try {
                const params = { service: 'getCentrosPobladosPorDistrito', IdDistrito }
                const {data} = await this.form.get('/common', {params})
                return data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
                return []
            }
        },

        async handleBuscadorDistrito({action, ubigeo}, context) {
            // console.log(`handleBuscadorDistrito${context}`, action, ubigeo, context)
            this[`showBuscadorDistrito${context}`] = false
            if( action=='select'){
                if( this.form[`IdDistrito${context}`] != ubigeo.IdDistrito ){

                    this.form[`IdDistrito${context}`] = ubigeo.IdDistrito
                    this.form[`Distrito${context}`] = ubigeo.NombreDistrito
                    this.form[`IdCentroPoblado${context}`] = null
                    // this[`centrosPoblados${context}`] = await this.getCentrosPobladosPorDistrito(this.form[`IdDistrito${context}`])


                    this.loadingCP[context] = true
                    this[`centrosPoblados${context}`] = await this.$store.dispatch('repo/ubigeo/centrosPoblados', {
                        IdDistrito: this.form[`IdDistrito${context}`]
                    })
                    this.loadingCP[context] = false
                }
            }
        },
    }
}
</script>

<style>

</style>
