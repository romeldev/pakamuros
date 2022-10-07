<template>
<div>
    <v-tabs dense v-model="tabUbigeo">
        <v-tab>Datos domicilio</v-tab>
        <v-tab>Datos procedencia</v-tab>
        <v-tab>Datos nacimiento</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tabUbigeo" class="mt-3">
        <!-- domicilio -->
        <v-tab-item>
            <v-row class="py-3">
                <!-- IdDistritoDomicilio -->
                <v-col cols="12" sm="6">

                    <BuscardorDistrito
                        v-if="showBuscadorDistritoDomicilio"
                        ref="buscadorDistritoDomicilio"
                        @change="handleBuscadorDistritoDomicilio"
                    />

                    <v-text-field dense
                        v-else
                        :label="`Distrito ${form.IdDistritoDomicilio||''}`"
                        v-model="form.NombreDistritoDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoDomicilio')"
                        :error-messages="form.errors.get('IdDistritoDomicilio')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoDomicilio? 'mdi-close': ''"
                        @click:append="showBuscadorDistritoDomicilio=true"
                        @click:prepend-inner="clearDistritoDomicilio()"
                        readonly
                    ></v-text-field>

                </v-col>
                <!-- IdCentroPobladoDomicilio -->
                <v-col cols="12" sm="6">
                    <v-select dense
                        item-value="IdCentroPoblado"
                        item-text="Nombre"
                        :items="domicilioCentrosPoblados"
                        :label="`Centro Poblado ${form.IdCentroPobladoDomicilio||''}`"
                        v-model="form.IdCentroPobladoDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoDomicilio')"
                        :error-messages="form.errors.get('IdCentroPobladoDomicilio')"
                    ></v-select>
                </v-col>
                <!-- IdPaisDomicilio -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        item-value="IdPais"
                        item-text="Nombre"
                        label="Pais"
                        v-model="form.IdPaisDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisDomicilio')"
                        :error-messages="form.errors.get('IdPaisDomicilio')"
                    ></v-autocomplete>
                </v-col>
                <!-- DireccionDomicilio -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Direccion"
                        v-model="form.DireccionDomicilio"
                        hide-details="auto"
                        :error="form.errors.has('DireccionDomicilio')"
                        :error-messages="form.errors.get('DireccionDomicilio')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- procedencia -->
        <v-tab-item>
            <v-row class="pt-3">
                <!-- IdDistritoProcedencia -->
                <v-col cols="12" sm="6">
                    <buscardor-distrito
                        v-if="showBuscadorDistritoProcedencia"
                        ref="buscadorDistritoProcedencia"
                        @change="handleBuscadorDistritoProcedencia"
                    />

                    <v-text-field dense
                        v-else
                        :label="`Distritos ${form.IdDistritoProcedencia||''}`"
                        v-model="form.NombreDistritoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoProcedencia')"
                        :error-messages="form.errors.get('IdDistritoProcedencia')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoProcedencia? 'mdi-close': ''"
                        @click:append="showBuscadorDistritoProcedencia=true"
                        @click:prepend-inner="clearDistritoProcedencia()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoProcedencia -->
                <v-col cols="12" sm="6">
                    <v-select dense
                        item-value="IdCentroPoblado"
                        item-text="Nombre"
                        :items="procedenciaCentrosPoblados"
                        :label="`Centro Poblado ${form.IdCentroPobladoProcedencia||''}`"
                        v-model="form.IdCentroPobladoProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoProcedencia')"
                        :error-messages="form.errors.get('IdCentroPobladoProcedencia')"
                    ></v-select>
                </v-col>
                <!-- IdPaisProcedencia -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        item-value="IdPais"
                        item-text="Nombre"
                        label="Pais"
                        v-model="form.IdPaisProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisProcedencia')"
                        :error-messages="form.errors.get('IdPaisProcedencia')"
                    ></v-autocomplete>
                </v-col>
                <!-- procedenciaIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-checkbox dense
                        label="Ingual que el domicilio"
                        v-model="procedenciaIgualQueDomicilio"
                        hide-details="auto"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-tab-item>
        <!-- nacimiento -->
        <v-tab-item>
            <v-row class="pt-3">
                <!-- IdDistritoNacimiento -->
                <v-col cols="12" sm="6">
                    <buscardor-distrito
                        v-if="showBuscadorDistritoNacimiento"
                        ref="buscadorDistritoNacimiento"
                        @change="handleBuscadorDistritoNacimiento"
                    />

                    <v-text-field dense
                        v-else
                        :label="`Distritos ${form.IdDistritoNacimiento||''}`"
                        v-model="form.NombreDistritoNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdDistritoNacimiento')"
                        :error-messages="form.errors.get('IdDistritoNacimiento')"
                        append-icon="mdi-magnify"
                        :prepend-inner-icon="form.IdDistritoNacimiento? 'mdi-close': ''"
                        @click:append="showBuscadorDistritoNacimiento=true"
                        @click:prepend-inner="clearDistritoNacimiento()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- IdCentroPobladoNacimiento -->
                <v-col cols="12" sm="6">
                    <v-select dense
                        item-value="IdCentroPoblado"
                        item-text="Nombre"
                        :items="nacimientoCentrosPoblados"
                        :label="`Centro Poblado ${form.IdCentroPobladoNacimiento||''}`"
                        v-model="form.IdCentroPobladoNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdCentroPobladoNacimiento')"
                        :error-messages="form.errors.get('IdCentroPobladoNacimiento')"
                    ></v-select>
                </v-col>
                <!-- IdPaisNacimiento -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="paises"
                        item-value="IdPais"
                        item-text="Nombre"
                        label="Pais"
                        v-model="form.IdPaisProcedencia"
                        hide-details="auto"
                        :error="form.errors.has('IdPaisProcedencia')"
                        :error-messages="form.errors.get('IdPaisProcedencia')"
                    ></v-autocomplete>
                </v-col>
                <!-- nacimientoIgualQueDomicilio -->
                <v-col cols="12" sm="6">
                    <v-checkbox dense
                        label="Igual que el domicilio"
                        v-model="nacimientoIgualQueDomicilio"
                        hide-details="auto"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-tab-item>
    </v-tabs-items>
</div>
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
    },

    data() {
        return {
            tabUbigeo: false,

            domicilioCentrosPoblados: [],
            procedenciaCentrosPoblados: [],
            nacimientoCentrosPoblados: [],

            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            showBuscadorDistritoDomicilio: false,
            showBuscadorDistritoProcedencia: false,
            showBuscadorDistritoNacimiento: false,
        }
    },

    methods: {

        async autoloadCP() {
            if( this.form.IdDistritoDomicilio ) {
                this.domicilioCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoDomicilio)
            }

            if( this.form.IdDistritoProcedencia ) {
                this.procedenciaCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoProcedencia)
            }

            if( this.form.IdDistritoNacimiento ) {
                this.nacimientoCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoNacimiento)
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

        async handleBuscadorDistritoDomicilio({action, ubigeo}) {
            this.showBuscadorDistritoDomicilio = false
            if( action=='select'){
                if( this.form.IdDistritoDomicilio != ubigeo.IdDistrito ){
                    this.form.IdDistritoDomicilio = ubigeo.IdDistrito
                    this.form.NombreDistritoDomicilio = ubigeo.NombreDistrito
                    this.form.IdCentroPobladoDomicilio = null
                    this.domicilioCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoDomicilio)
                }
            }
        },

        async handleBuscadorDistritoProcedencia({action, ubigeo}) {
            console.log('handleBuscadorDistritoProcedencia', action, ubigeo)
            this.showBuscadorDistritoProcedencia = false
            if( action=='select'){
                if( this.form.IdDistritoProcedencia != ubigeo.IdDistrito ){
                    this.form.IdDistritoProcedencia = ubigeo.IdDistrito
                    this.form.NombreDistritoProcedencia = ubigeo.NombreDistrito
                    this.form.IdCentroPobladoProcedencia = null
                    this.procedenciaCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoProcedencia)
                }
            }
        },

        async handleBuscadorDistritoNacimiento({action, ubigeo}) {
            this.showBuscadorDistritoNacimiento = false
            if( action=='select'){
                if( this.form.IdDistritoNacimiento != ubigeo.IdDistrito ){
                    this.form.IdDistritoNacimiento = ubigeo.IdDistrito
                    this.form.NombreDistritoNacimiento = ubigeo.NombreDistrito
                    this.form.IdCentroPobladoNacimiento = null
                    this.nacimientoCentrosPoblados = await this.getCentrosPobladosPorDistrito(this.form.IdDistritoNacimiento)
                }
            }
        },

        clearDistritoDomicilio(){
            this.form.IdDistritoDomicilio = null
            this.form.NombreDistritoDomicilio = null
            this.form.IdCentroPobladoDomicilio = null
            this.domicilioCentrosPoblados = []
        },

        clearDistritoProcedencia(){
            this.form.IdDistritoProcedencia = null
            this.form.NombreDistritoProcedencia = null
            this.form.IdCentroPobladoProcedencia = null
            this.procedenciaCentrosPoblados = []
        },

        clearDistritoNacimiento(){
            this.form.IdDistritoNacimiento = null
            this.form.NombreDistritoNacimiento = null
            this.form.IdCentroPobladoNacimiento = null
            this.nacimientoCentrosPoblados = []
        },
    }
}
</script>

<style>

</style>