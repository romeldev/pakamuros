<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- Causas.IdCausaExternaMorbilidad -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="causasEm"
                        label="Causa externa de morbilidad"
                        v-model="form.Causas.IdCausaExternaMorbilidad"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdCausaExternaMorbilidad')"
                        :error-messages="form.errors.get('Causas.IdCausaExternaMorbilidad')"
                        @change="handleCausasEM()"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdLugarEvento -->
                <v-col cols="12" sm="6" v-if="lugar_evento_show">
                    <v-autocomplete dense outlined
                        label="Lugar del evento"
                        :items="meta.lugar_evento_list"
                        v-model="form.Causas.IdLugarEvento"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdLugarEvento')"
                        :error-messages="form.errors.get('Causas.IdLugarEvento')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdTipoEvento -->
                <v-col cols="12" sm="6" v-if="tipo_evento_show">
                    <v-autocomplete dense outlined
                        :items="meta.tipo_evento_list"
                        label="Tipo de evento"
                        v-model="form.Causas.IdTipoEvento"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdTipoEvento')"
                        :error-messages="form.errors.get('Causas.IdTipoEvento')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdSeguridad -->
                <v-col cols="12" sm="6" v-if="seguridad_show">
                    <v-autocomplete dense outlined
                        :items="meta.seguridad_list"
                        label="Seguridad"
                        v-model="form.Causas.IdSeguridad"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdSeguridad')"
                        :error-messages="form.errors.get('Causas.IdSeguridad')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdRelacionAgresorVictima -->
                <v-col cols="12" sm="6" v-if="relacion_agresor_victima_show">
                    <v-autocomplete dense outlined
                        :items="meta.relacion_agresor_victima_list"
                        label="Relación agresor víctima"
                        v-model="form.Causas.IdRelacionAgresorVictima"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdRelacionAgresorVictima')"
                        :error-messages="form.errors.get('Causas.IdRelacionAgresorVictima')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdClaseAccidente -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-autocomplete dense outlined
                        :items="meta.clase_accidente_list"
                        label="Clase de accidente"
                        v-model="form.Causas.IdClaseAccidente"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdClaseAccidente')"
                        :error-messages="form.errors.get('Causas.IdClaseAccidente')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdTipoVehiculo -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-autocomplete dense outlined
                        :items="meta.tipo_vehiculo_list"
                        label="Tipo de vehículo"
                        v-model="form.Causas.IdTipoVehiculo"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdTipoVehiculo')"
                        :error-messages="form.errors.get('Causas.IdTipoVehiculo')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdTipoTransporte -->
                <v-col cols="12" sm="6" v-if="tipo_transporte_show">
                    <v-autocomplete dense outlined
                        :items="meta.tipo_transporte_list"
                        label="Tipo de transporte"
                        v-model="form.Causas.IdTipoTransporte"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdTipoTransporte')"
                        :error-messages="form.errors.get('Causas.IdTipoTransporte')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdUbicacionLesionado -->
                <v-col cols="12" sm="6" v-if="ubicacion_lesionado_show">
                    <v-autocomplete dense outlined
                        :items="meta.ubicacion_lesionado_list"
                        label="Ubicación del lesionado"
                        v-model="form.Causas.IdUbicacionLesionado"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdUbicacionLesionado')"
                        :error-messages="form.errors.get('Causas.IdUbicacionLesionado')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdPosicionLesionadoALAB -->
                <v-col cols="12" sm="6" v-if="posicion_lesionado_alab_show">
                    <v-autocomplete dense outlined
                        :items="meta.posicion_lesionado_alab_list"
                        label="Posición del lesionado ALAB"
                        v-model="form.Causas.IdPosicionLesionadoALAB"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdPosicionLesionadoALAB')"
                        :error-messages="form.errors.get('Causas.IdPosicionLesionadoALAB')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdGrupoOcupacionalALAB -->
                <v-col cols="12" sm="6" v-if="grupo_ocupacional_alab_show">
                    <v-autocomplete dense outlined
                        :items="meta.grupo_ocupacional_alab_list"
                        label="Grupo ocupacional ALAB"
                        v-model="form.Causas.IdGrupoOcupacionalALAB"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdGrupoOcupacionalALAB')"
                        :error-messages="form.errors.get('Causas.IdGrupoOcupacionalALAB')"
                    ></v-autocomplete>
                </v-col>
                <!-- Causas.IdTipoAgenteAGAN -->
                <v-col cols="12" sm="6" v-if="tipo_agente_agan_show">
                    <v-autocomplete dense outlined
                        :items="meta.tipo_agente_agan_list"
                        label="Tipo de agente ALAB"
                        v-model="form.Causas.IdTipoAgenteAGAN"
                        hide-details="auto"
                        :error="form.errors.has('Causas.IdTipoAgenteAGAN')"
                        :error-messages="form.errors.get('Causas.IdTipoAgenteAGAN')"
                    ></v-autocomplete>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        causasEm: { type: Array, default: () => [] },
    },

    data() {
        return {
            loadingMeta: false,
            sghEmergenciaConsultorios: 2,
            sghEmergenciaObservacion: 4,

            lugar_evento_show: false,
            tipo_evento_show: false,
            seguridad_show: false,
            relacion_agresor_victima_show: false,
            clase_accidente_show: false,
            tipo_vehiculo_show: false,
            tipo_transporte_show: false,
            ubicacion_lesionado_show: false,
            posicion_lesionado_alab_show: false,
            grupo_ocupacional_alab_show: false,
            tipo_agente_agan_show: false,


            meta: new Form({
                lugar_evento_list: [],
                tipo_evento_list: [],
                seguridad_list: [],
                relacion_agresor_victima_list: [],
                clase_accidente_list: [],
                tipo_vehiculo_list: [],
                tipo_transporte_list: [],
                ubicacion_lesionado_list: [],
                posicion_lesionado_alab_list: [],
                grupo_ocupacional_alab_list: [],
                tipo_agente_agan_list: [],
            }),

            metaRequire: [],
        }
    },

    watch:{
        'form.Causas.IdCausaExternaMorbilidad'(newVal){
            this.loadDataSelects()
        }
    },

    methods: {
        resetCombos() {
            this.lugar_evento_show = false
            this.tipo_evento_show = false
            this.seguridad_show = false
            this.relacion_agresor_victima_show = false
            this.clase_accidente_show = false
            this.tipo_vehiculo_show = false
            this.tipo_transporte_show = false
            this.ubicacion_lesionado_show = false
            this.posicion_lesionado_alab_show = false
            this.grupo_ocupacional_alab_show = false
            this.tipo_agente_agan_show = false
        },

        clearCausasEM() {
            this.form.Causas.IdLugarEvento = null
            this.form.Causas.IdTipoEvento = null
            this.form.Causas.IdSeguridad = null
            this.form.Causas.IdRelacionAgresorVictima = null
            this.form.Causas.IdClaseAccidente = null
            this.form.Causas.IdTipoVehiculo = null
            this.form.Causas.IdTipoTransporte = null
            this.form.Causas.IdUbicacionLesionado = null
            this.form.Causas.IdPosicionLesionadoALAB = null
            this.form.Causas.IdGrupoOcupacionalALAB = null
            this.form.Causas.IdTipoAgenteAGAN = null
        },

        handleCausasEM() {
            this.clearCausasEM()
            this.loadDataSelects()
        },

        loadDataSelects() { 
            let causaEM = this.form.Causas.IdCausaExternaMorbilidad
            
            this.metaRequire = []

            this.lugar_evento_show = false
            if([1, 2, 3, 4, 5, 6, 7, 8, 9].includes(causaEM)) {
                this.lugar_evento_show = true
                this.metaRequire.push('lugar_evento_list')
            }

            this.tipo_evento_show = false
            if([1, 2, 3, 5, 6, 7, 8, 9].includes(causaEM)) {
                this.tipo_evento_show = true
                this.metaRequire.push('tipo_evento_list')
            }

            this.seguridad_show = false
            if([2, 3, 5, 6, 7, 8, 9].includes(causaEM)) {
                this.seguridad_show = true
                this.metaRequire.push('seguridad_list')
            }

            this.relacion_agresor_victima_show = false
            if([1].includes(causaEM)) {
                this.relacion_agresor_victima_show = true
                this.metaRequire.push('relacion_agresor_victima_list')
            }

            this.clase_accidente_show = false
            this.tipo_vehiculo_show = false
            this.tipo_transporte_show = false
            this.ubicacion_lesionado_show = false
            if([2, 3].includes(causaEM)) {
                this.clase_accidente_show = true
                this.tipo_vehiculo_show = true
                this.tipo_transporte_show = true
                this.ubicacion_lesionado_show = true

                this.metaRequire.push('clase_accidente_list')
                this.metaRequire.push('tipo_vehiculo_list')
                this.metaRequire.push('tipo_transporte_list')
                this.metaRequire.push('ubicacion_lesionado_list')
            }

            this.posicion_lesionado_alab_show = false
            this.grupo_ocupacional_alab_show = false
            if([5].includes(causaEM)) {
                this.posicion_lesionado_alab_show = true
                this.grupo_ocupacional_alab_show = true
                this.metaRequire.push('posicion_lesionado_alab_list')
                this.metaRequire.push('grupo_ocupacional_alab_list')
            }

            this.tipo_agente_agan_show = false
            if([6].includes(causaEM)) {
                this.tipo_agente_agan_show = true
                this.metaRequire.push('tipo_agente_agan_list')
            }

            this.getMetaDinamic()
        },

        async getMetaDinamic() {
            if(this.metaRequire.length==0) return
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaDinamicCuasasEM', datasets: this.metaRequire}
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta.fill(data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>
