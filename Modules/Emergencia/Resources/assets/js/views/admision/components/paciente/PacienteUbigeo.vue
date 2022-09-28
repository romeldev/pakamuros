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
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoDomicilio')"
                                @change="changeUbigeo('Departamento', 'Domicilio')"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioProvincias"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaDomicilio')"
                                @change="changeUbigeo('Provincia', 'Domicilio')"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioDistritos"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoDomicilio||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoDomicilio"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoDomicilio')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoDomicilio')"
                                @change="changeUbigeo('Distrito', 'Domicilio')"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoDomicilio -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioCentrosPoblados"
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
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoProcedencia')"
                                @change="changeUbigeo('Departamento', 'Procedencia')"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaProvincias"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaProcedencia')"
                                @change="changeUbigeo('Provincia', 'Procedencia')"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaDistritos"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoProcedencia||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoProcedencia')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoProcedencia')"
                                @change="changeUbigeo('Distrito', 'Procedencia')"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoProcedencia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaCentrosPoblados"
                                :label="`Centro Poblado ${form.paciente.ubigeo.IdCentroPobladoProcedencia||''}`"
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
                                label="Departamento"
                                v-model="form.paciente.ubigeo.IdDepartamentoNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDepartamentoNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDepartamentoNacimiento')"
                                @change="changeUbigeo('Departamento', 'Nacimiento')"
                            ></v-select>
                        </v-col>
                        <!-- IdProvinciaNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoProvincias"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.IdProvinciaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdProvinciaNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdProvinciaNacimiento')"
                                @change="changeUbigeo('Provincia', 'Nacimiento')"
                            ></v-select>
                        </v-col>
                        <!-- IdDistritoNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoDistritos"
                                :label="`Distrito ${form.paciente.ubigeo.IdDistritoNacimiento||''}`"
                                v-model="form.paciente.ubigeo.IdDistritoNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.IdDistritoNacimiento')"
                                :error-messages="form.errors.get('paciente.ubigeo.IdDistritoNacimiento')"
                                @change="changeUbigeo('Distrito', 'Nacimiento')"
                            ></v-select>
                        </v-col>
                        <!-- IdCentroPobladoNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoCentrosPoblados"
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
        // departamentos: { type: Array, default: () => [] },
    },

    data() {
        return {
            tab: 0,
            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,
            autoload: false,
        }
    },

    mounted() {
        // this.getDomicilioProvincias()
        // this.getProcedenciaProvincias()
        // this.getNacimientoProvincias()

        console.log(this.form.paciente.ubigeo.IdDepartamentoDomicilio)
    },

    computed: {
        departamentos() {
            return Object.keys(ubigeoDB).map(key => {
                return {
                    value: ubigeoDB[key].id,
                    text: ubigeoDB[key].name,
                }
            })
        },

        // domicilio
        domicilioProvincias() { return this.getProvincias(
            this.form.paciente.ubigeo.IdDepartamentoDomicilio
        )},
        domicilioDistritos() { return this.getDistritos(
            this.form.paciente.ubigeo.IdDepartamentoDomicilio,
            this.form.paciente.ubigeo.IdProvinciaDomicilio
        )},
        domicilioCentrosPoblados() { return this.getCentrosPoblados(
            this.form.paciente.ubigeo.IdDepartamentoDomicilio,
            this.form.paciente.ubigeo.IdProvinciaDomicilio,
            this.form.paciente.ubigeo.IdDistritoDomicilio,
        )},

        // provedencia
        procedenciaProvincias() { return this.getProvincias(
            this.form.paciente.ubigeo.IdDepartamentoProcedencia
        )},
        procedenciaDistritos() { return this.getDistritos(
            this.form.paciente.ubigeo.IdDepartamentoProcedencia,
            this.form.paciente.ubigeo.IdProvinciaProcedencia
        )},
        procedenciaCentrosPoblados() { return this.getCentrosPoblados(
            this.form.paciente.ubigeo.IdDepartamentoProcedencia,
            this.form.paciente.ubigeo.IdProvinciaProcedencia,
            this.form.paciente.ubigeo.IdDistritoProcedencia,
        )},

        // nacimiento
        nacimientoProvincias() { return this.getProvincias(
            this.form.paciente.ubigeo.IdDepartamentoNacimiento,
        )},
        nacimientoDistritos() { return this.getDistritos(
            this.form.paciente.ubigeo.IdDepartamentoNacimiento,
            this.form.paciente.ubigeo.IdProvinciaNacimiento,
        )},
        nacimientoCentrosPoblados() { return this.getCentrosPoblados(
            this.form.paciente.ubigeo.IdDepartamentoNacimiento,
            this.form.paciente.ubigeo.IdProvinciaNacimiento,
            this.form.paciente.ubigeo.IdDistritoNacimiento,
        )},

    },

    methods: {
        async loadAutoSelect() {
            // this.autoload = true
            // await this.getDomicilioProvincias()
            // await this.getProcedenciaProvincias()
            // await this.getNacimientoProvincias()
            // this.autoload = false
        },

        getProvincias(IdDepartamento) {
            if(IdDepartamento) {
                const items = ubigeoDB[IdDepartamento].provincias
                return Object.keys(items).map(key => {
                    return {
                        value: items[key].id,
                        text: items[key].name,
                    }
                })
            }
            return []
        },

        getDistritos(IdDepartamento, IdProvincia) {
            if(IdDepartamento && IdProvincia) {
                // console.log('getDistritos', IdProvincia)
                // return []
                const items = ubigeoDB[IdDepartamento].provincias[IdProvincia].distritos
                return Object.keys(items).map(key => {
                    return {
                        value: items[key].id,
                        text: items[key].name,
                    }
                })
            }
            return []
        },

        getCentrosPoblados(IdDepartamento, IdProvincia, IdDistrito) {
            if(IdDepartamento && IdProvincia && IdDistrito) {
                const items = ubigeoDB[IdDepartamento].provincias[IdProvincia].distritos[IdDistrito].centrosPoblados
                return Object.keys(items).map(key => {
                    return {
                        value: items[key].id,
                        text: items[key].name,
                    }
                })
            }
            return []
        },

        changeDomicilioProvincias() { 
            this.form.paciente.ubigeo.IdProvinciaDomicilio = null
            this.form.paciente.ubigeo.IdDistritoDomicilio = null
            this.form.paciente.ubigeo.IdCentroPobladoDomicilio = null
        },

        changeUbigeo(place, context) {
            if(place=='Departamento'){
                this.form.paciente.ubigeo[`IdProvincia${context}`] = null
                this.form.paciente.ubigeo[`IdDistrito${context}`] = null
                this.form.paciente.ubigeo[`IdCentroPoblado${context}`] = null
            }
            if(place=='Provincia'){
                this.form.paciente.ubigeo[`IdDistrito${context}`] = null
                this.form.paciente.ubigeo[`IdCentroPoblado${context}`] = null
            }
            if(place=='Distrito'){
                this.form.paciente.ubigeo[`IdCentroPoblado${context}`] = null
            }
        },
    }
}
</script>

<style>

</style>
