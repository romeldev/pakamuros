<template>
    <v-card outlined>
        <!-- <v-card-subtitle>
            UBIGEO
        </v-card-subtitle> -->
        <v-card-text>
            <v-tabs dense
                v-model="tab"
            >
                <v-tab>Datos domicilio</v-tab>
                <v-tab>Datos procedencia</v-tab>
                <v-tab>Datos nacimiento</v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab" class="mt-3">
                <!-- domicilio -->
                <v-tab-item>
                    <v-row class="py-3">
                        <!-- IdDepartamentoDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoDomicilio')"
                                @change="getDomicilioProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaDomicilio')"
                                @change="getDomicilioDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoDomicilio||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoDomicilio')"
                                @change="getDomicilioCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                :label="`Centro Poblado ${form.paciente.ubigeo.IdCentroPobladoDomicilio||''}`"
                                v-model="form.paciente.ubigeo.IdCentroPobladoDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdCentroPobladoDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdCentroPobladoDomicilio')"
                            ></v-select>
                        </v-col>
                        <!-- IdPaisDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.IdPaisDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdPaisDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdPaisDomicilio')"
                            ></v-select>
                        </v-col>
                        <!-- DireccionDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Direccion"
                                v-model="form.paciente.ubigeo.DireccionDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.DireccionDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.DireccionDomicilio')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-tab-item>
                <!-- procedencia -->
                <v-tab-item>
                    <v-row class="pt-3">
                        <!-- IdDepartamentoProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoProcedencia')"
                                @change="getProcedenciaProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaProcedencia')"
                                @change="getProcedenciaDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoProcedencia||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoProcedencia')"
                                @change="getProcedenciaCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                :label="`Centro Poblado ${form.paciente.ubigeo.IdDistritoProcedencia||''}`"
                                v-model="form.paciente.ubigeo.IdCentroPobladoProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdCentroPobladoProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdCentroPobladoProcedencia')"
                            ></v-select>
                        </v-col>
                        <!-- IdPaisProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.IdPaisProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdPaisProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdPaisProcedencia')"
                            ></v-select>
                        </v-col>

                        <!-- procedenciaIgualQueDomicilio -->
                        <v-col cols="12" sm="6" md="4">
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
                        <!-- IdDepartamentoNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoNacimiento')"
                                @change="getNacimientoProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaNacimiento')"
                                @change="getNacimientoDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoNacimiento||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoNacimiento')"
                                @change="getNacimientoCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                :label="`Centro Poblado ${form.paciente.ubigeo.IdCentroPobladoNacimiento||''}`"
                                v-model="form.paciente.ubigeo.IdCentroPobladoNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdCentroPobladoNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdCentroPobladoNacimiento')"
                            ></v-select>
                        </v-col>
                        <!-- IdPaisNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.IdPaisProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdPaisProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdPaisProcedencia')"
                            ></v-select>
                        </v-col>

                        <!-- nacimientoIgualQueDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-checkbox dense
                                label="Igual que el domicilio"
                                v-model="nacimientoIgualQueDomicilio"
                                hide-details="auto"
                            ></v-checkbox>
                        </v-col>
                    </v-row>
                </v-tab-item>
            </v-tabs-items>
        </v-card-text>
    </v-card>
</template>

<script>
import ubigeoDB from '@/data/ubigeoCP.json'

export default {
    props: {
        form: { type: Object },
        paises: { type: Array, default: () => [] },
        departamentos: { type: Array, default: () => [] },
    },

    data() {
        return {
            tab: 0,
            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            domicilioProvincias: [],
            domicilioDistritos: [],
            domicilioCentrosPoblados: [],

            procedenciaProvincias: [],
            procedenciaDistritos: [],
            procedenciaCentrosPoblados: [],

            nacimientoProvincias: [],
            nacimientoDistritos: [],
            nacimientoCentrosPoblados: [],

            autoload: false,
        }
    },

    mounted() {

        console.log('ubigeoDB', ubigeoDB)
        this.getDomicilioProvincias()
        this.getProcedenciaProvincias()
        this.getNacimientoProvincias()
    },

    computed: {
        departamentosDomicilio() {
            return ubigeoDB.map(x => {
                return {
                    'IdDepartamento': x.id,
                    'Nombre': x.name
                }
            })
        },
    },

    methods: {
        async loadAutoSelect() {
            this.autoload = true
            await this.getDomicilioProvincias()
            await this.getProcedenciaProvincias()
            await this.getNacimientoProvincias()
            this.autoload = false
        },

        // domicilio
        async getDomicilioProvincias() {

            if(!this.autoload) {
                this.form.paciente.ubigeo.IdProvinciaDomicilio = null
                this.form.paciente.ubigeo.IdDistritoDomicilio = null
                this.form.paciente.ubigeo.IdCentroPobladoDomicilio = null
            }
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.IdDepartamentoDomicilio
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioProvincias = data.provincias

                if(this.autoload) await this.getDomicilioDistritos()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getDomicilioDistritos() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdDistritoDomicilio = null
                this.form.paciente.ubigeo.IdCentroPobladoDomicilio = null
            }
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.IdProvinciaDomicilio
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioDistritos = data.distritos

                if(this.autoload) this.getDomicilioCentrosPoblados()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getDomicilioCentrosPoblados() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdCentroPobladoDomicilio = null
            }

            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.IdDistritoDomicilio
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioCentrosPoblados = data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        // procedencia
        async getProcedenciaProvincias() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdProvinciaProcedencia = null
                this.form.paciente.ubigeo.IdDistritoProcedencia = null
                this.form.paciente.ubigeo.IdCentroPobladoProcedencia = null
            }
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.IdDepartamentoProcedencia
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaProvincias = data.provincias

                if(this.autoload) await this.getProcedenciaDistritos()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getProcedenciaDistritos() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdDistritoProcedencia = null
                this.form.paciente.ubigeo.IdCentroPobladoProcedencia = null
            }
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.IdProvinciaProcedencia
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaDistritos = data.distritos

                if(this.autoload) await this.getProcedenciaCentrosPoblados()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getProcedenciaCentrosPoblados() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdCentroPobladoProcedencia = null
            }
            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.IdDistritoProcedencia
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaCentrosPoblados = data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        // nacimiento
        async getNacimientoProvincias() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdProvinciaNacimiento = null
                this.form.paciente.ubigeo.IdDistritoNacimiento = null
                this.form.paciente.ubigeo.IdCentroPobladoNacimiento = null
            }
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.IdDepartamentoNacimiento
                }
                const {data} = await this.form.get('/common', {params})
                this.nacimientoProvincias = data.provincias

                if(this.autoload) await this.getNacimientoDistritos()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getNacimientoDistritos() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdDistritoNacimiento = null
                this.form.paciente.ubigeo.IdCentroPobladoNacimiento = null
            }
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.IdProvinciaNacimiento
                }
                const {data} = await this.form.get('/common', {params})
                this.nacimientoDistritos = data.distritos
                if(this.autoload) await this.getNacimientoCentrosPoblados()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getNacimientoCentrosPoblados() {
            if(!this.autoload) {
                this.form.paciente.ubigeo.IdCentroPobladoNacimiento = null
            }
            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.IdDistritoNacimiento
                }
                const {data} = await this.form.get('/common', {params})
                this.nacimientoCentrosPoblados = data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
    }
}
</script>

<style>

</style>
