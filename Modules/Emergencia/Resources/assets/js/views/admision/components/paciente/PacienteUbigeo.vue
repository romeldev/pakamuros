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
                        <!-- departamento_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.domicilio.departamento_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.departamento_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.departamento_id')"
                                @change="getDomicilioProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- provincia_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.domicilio.provincia_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.provincia_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.provincia_id')"
                                @change="getDomicilioDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- distrito_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                label="Distrito"
                                v-model="form.paciente.ubigeo.domicilio.distrito_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.distrito_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.distrito_id')"
                                @change="getDomicilioCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- centro_poblado_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="domicilioCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                label="Centro Poblado"
                                v-model="form.paciente.ubigeo.domicilio.centro_poblado_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.centro_poblado_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.centro_poblado_id')"
                            ></v-select>
                        </v-col>
                        <!-- pais_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.domicilio.pais_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.pais_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.pais_id')"
                            ></v-select>
                        </v-col>

                        <!-- direccion -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Direccion"
                                v-model="form.paciente.ubigeo.domicilio.direccion"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.domicilio.direccion')"
                                :error-messages="form.errors.get('paciente.ubigeo.domicilio.direccion')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-tab-item>
                <!-- procedencia -->
                <v-tab-item>
                    <v-row class="pt-3">
                        <!-- departamento_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.procedencia.departamento_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.departamento_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.departamento_id')"
                                @change="getProcedenciaProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- provincia_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.procedencia.provincia_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.provincia_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.provincia_id')"
                                @change="getProcedenciaDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- distrito_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                label="Distrito"
                                v-model="form.paciente.ubigeo.procedencia.distrito_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.distrito_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.distrito_id')"
                                @change="getProcedenciaCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- centro_poblado_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="procedenciaCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                label="Centro Poblado"
                                v-model="form.paciente.ubigeo.procedencia.centro_poblado_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.centro_poblado_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.centro_poblado_id')"
                            ></v-select>
                        </v-col>
                        <!-- pais_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.procedencia.pais_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.pais_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.pais_id')"
                            ></v-select>
                        </v-col>

                        <!-- direccion -->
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
                        <!-- departamento_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="departamentos"
                                item-value="IdDepartamento"
                                item-text="Nombre"
                                label="Departamento"
                                v-model="form.paciente.ubigeo.nacimiento.departamento_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.nacimiento.departamento_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.nacimiento.departamento_id')"
                                @change="getNacimientoProvincias()"
                            ></v-select>
                        </v-col>
                        <!-- provincia_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoProvincias"
                                item-value="IdProvincia"
                                item-text="Nombre"
                                label="Provincia"
                                v-model="form.paciente.ubigeo.nacimiento.provincia_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.nacimiento.provincia_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.nacimiento.provincia_id')"
                                @change="getNacimientoDistritos()"
                            ></v-select>
                        </v-col>
                        <!-- distrito_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoDistritos"
                                item-value="IdDistrito"
                                item-text="Nombre"
                                label="Distrito"
                                v-model="form.paciente.ubigeo.nacimiento.distrito_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.nacimiento.distrito_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.nacimiento.distrito_id')"
                                @change="getNacimientoCentrosPoblados()"
                            ></v-select>
                        </v-col>
                        <!-- centro_poblado_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="nacimientoCentrosPoblados"
                                item-value="IdCentroPoblado"
                                item-text="Nombre"
                                label="Centro Poblado"
                                v-model="form.paciente.ubigeo.nacimiento.centro_poblado_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.nacimiento.centro_poblado_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.nacimiento.centro_poblado_id')"
                            ></v-select>
                        </v-col>
                        <!-- pais_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="paises"
                                item-value="IdPais"
                                item-text="Nombre"
                                label="Pais"
                                v-model="form.paciente.ubigeo.procedencia.pais_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.ubigeo.procedencia.pais_id')"
                                :error-messages="form.errors.get('paciente.ubigeo.procedencia.pais_id')"
                            ></v-select>
                        </v-col>

                        <!-- direccion -->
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
        }
    },

    mounted() {
        this.getDomicilioProvincias()
        this.getProcedenciaProvincias()
        this.getNacimientoProvincias()
    },

    methods: {
        // domicilio
        async getDomicilioProvincias() {
            this.form.paciente.ubigeo.domicilio.provincia_id = null
            this.form.paciente.ubigeo.domicilio.distrito_id = null
            this.form.paciente.ubigeo.domicilio.centro_poblado_id = null
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.domicilio.departamento_id
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioProvincias = data.provincias
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getDomicilioDistritos() {
            this.form.paciente.ubigeo.domicilio.distrito_id = null
            this.form.paciente.ubigeo.domicilio.centro_poblado_id = null
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.domicilio.provincia_id
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioDistritos = data.distritos
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getDomicilioCentrosPoblados() {
            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.domicilio.distrito_id
                }
                const {data} = await this.form.get('/common', {params})
                this.domicilioCentrosPoblados = data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        // procedencia
        async getProcedenciaProvincias() {
            this.form.paciente.ubigeo.procedencia.provincia_id = null
            this.form.paciente.ubigeo.procedencia.distrito_id = null
            this.form.paciente.ubigeo.procedencia.centro_poblado_id = null
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.procedencia.departamento_id
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaProvincias = data.provincias
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getProcedenciaDistritos() {
            this.form.paciente.ubigeo.domicilio.distrito_id = null
            this.form.paciente.ubigeo.domicilio.centro_poblado_id = null
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.procedencia.provincia_id
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaDistritos = data.distritos
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getProcedenciaCentrosPoblados() {
            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.procedencia.distrito_id
                }
                const {data} = await this.form.get('/common', {params})
                this.procedenciaCentrosPoblados = data.centros_poblados
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        // nacimiento
        async getNacimientoProvincias() {
            this.form.paciente.ubigeo.nacimiento.provincia_id = null
            this.form.paciente.ubigeo.nacimiento.distrito_id = null
            this.form.paciente.ubigeo.nacimiento.centro_poblado_id = null
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.paciente.ubigeo.nacimiento.departamento_id
                }
                const {data} = await this.form.get('/common', {params})
                this.nacimientoProvincias = data.provincias
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getNacimientoDistritos() {
            this.form.paciente.ubigeo.domicilio.distrito_id = null
            this.form.paciente.ubigeo.domicilio.centro_poblado_id = null
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.paciente.ubigeo.nacimiento.provincia_id
                }
                const {data} = await this.form.get('/common', {params})
                this.nacimientoDistritos = data.distritos
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        async getNacimientoCentrosPoblados() {
            try {
                const params = {
                    service: 'getCentrosPobladosPorDistrito',
                    distrito_id: this.form.paciente.ubigeo.nacimiento.distrito_id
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