<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- causas.causa_externa_morbilidad -->
                <v-col cols="12" sm="6">
                    <v-select dense clearable
                        :items="causasExternasMorbilidad"
                        item-value="IdCausaExternaMorbilidad"
                        item-text="DescripcionLarga"
                        label="Causa externa de morbilidad"
                        v-model="form.causas.causa_externa_morbilidad"
                        hide-details="auto"
                        :error="form.errors.has('causas.causa_externa_morbilidad')"
                        :error-messages="form.errors.get('causas.causa_externa_morbilidad')"
                        @change="handleCausasEM()"
                    ></v-select>
                </v-col>
                <!-- causas.lugar_evento -->
                <v-col cols="12" sm="6" v-if="lugar_evento_show">
                    <v-select dense
                        label="Lugar del evento"
                        :items="meta.lugar_evento_list"
                        item-value="IdLugarEvento"
                        item-text="DescripcionLarga"
                        v-model="form.causas.lugar_evento"
                        hide-details="auto"
                        :error="form.errors.has('causas.lugar_evento')"
                        :error-messages="form.errors.get('causas.lugar_evento')"
                    ></v-select>
                </v-col>
                <!-- causas.tipo_evento -->
                <v-col cols="12" sm="6" v-if="tipo_evento_show">
                    <v-select dense
                        :items="meta.tipo_evento_list"
                        item-value="IdTipoEvento"
                        item-text="DescripcionLarga"
                        label="Tipo de evento"
                        v-model="form.causas.tipo_evento"
                        hide-details="auto"
                        :error="form.errors.has('causas.tipo_evento')"
                        :error-messages="form.errors.get('causas.tipo_evento')"
                    ></v-select>
                </v-col>
                <!-- causas.seguridad -->
                <v-col cols="12" sm="6" v-if="seguridad_show">
                    <v-select dense
                        :items="meta.seguridad_list"
                        item-value="IdSeguridad"
                        item-text="DescripcionLarga"
                        label="causas.seguridad"
                        v-model="form.causas.seguridad"
                        hide-details="auto"
                        :error="form.errors.has('causas.seguridad')"
                        :error-messages="form.errors.get('causas.seguridad')"
                    ></v-select>
                </v-col>
                <!-- causas.relacion_agresor_victima -->
                <v-col cols="12" sm="6" v-if="relacion_agresor_victima_show">
                    <v-select dense
                        :items="meta.relacion_agresor_victima_list"
                        item-value="IdRelacionAgresorVictima"
                        item-text="DescripcionLarga"
                        label="Relacion agresor victima"
                        v-model="form.causas.relacion_agresor_victima"
                        hide-details="auto"
                        :error="form.errors.has('causas.relacion_agresor_victima')"
                        :error-messages="form.errors.get('causas.relacion_agresor_victima')"
                    ></v-select>
                </v-col>
                <!-- causas.clase_accidente -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.clase_accidente_list"
                        item-value="IdClaseAccidente"
                        item-text="DescripcionLarga"
                        label="Clase de accidente"
                        v-model="form.causas.clase_accidente"
                        hide-details="auto"
                        :error="form.errors.has('causas.clase_accidente')"
                        :error-messages="form.errors.get('causas.clase_accidente')"
                    ></v-select>
                </v-col>
                <!-- causas.tipo_vehiculo -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.tipo_vehiculo_list"
                        item-value="IdTipoVehiculo"
                        item-text="DescripcionLarga"
                        label="Tipo de vehiculo"
                        v-model="form.causas.tipo_vehiculo"
                        hide-details="auto"
                        :error="form.errors.has('causas.tipo_vehiculo')"
                        :error-messages="form.errors.get('causas.tipo_vehiculo')"
                    ></v-select>
                </v-col>
                <!-- causas.tipo_transporte -->
                <v-col cols="12" sm="6" v-if="tipo_transporte_show">
                    <v-select dense
                        :items="meta.tipo_transporte_list"
                        item-value="IdTipoTransporte"
                        item-text="DescripcionLarga"
                        label="Tipo de transporte"
                        v-model="form.causas.tipo_transporte"
                        hide-details="auto"
                        :error="form.errors.has('causas.tipo_transporte')"
                        :error-messages="form.errors.get('causas.tipo_transporte')"
                    ></v-select>
                </v-col>
                <!-- causas.ubicacion_lesionado -->
                <v-col cols="12" sm="6" v-if="ubicacion_lesionado_show">
                    <v-select dense
                        :items="meta.ubicacion_lesionado_list"
                        item-value="IdUbicacionLesionado"
                        item-text="DescripcionLarga"
                        label="Ubicación del lesionado"
                        v-model="form.causas.ubicacion_lesionado"
                        hide-details="auto"
                        :error="form.errors.has('causas.ubicacion_lesionado')"
                        :error-messages="form.errors.get('causas.ubicacion_lesionado')"
                    ></v-select>
                </v-col>
                <!-- causas.posicion_lesionado_alab -->
                <v-col cols="12" sm="6" v-if="posicion_lesionado_alab_show">
                    <v-select dense
                        :items="meta.posicion_lesionado_alab_list"
                        item-value="IdPosicionLesionadoALAB"
                        item-text="DescripcionLarga"
                        label="Posición del lesionado ALAB"
                        v-model="form.causas.posicion_lesionado_alab"
                        hide-details="auto"
                        :error="form.errors.has('causas.posicion_lesionado_alab')"
                        :error-messages="form.errors.get('causas.posicion_lesionado_alab')"
                    ></v-select>
                </v-col>
                <!-- causas.grupo_ocupacional_alab -->
                <v-col cols="12" sm="6" v-if="grupo_ocupacional_alab_show">
                    <v-select dense
                        :items="meta.grupo_ocupacional_alab_list"
                        item-value="IdGrupoOcupacionalALAB"
                        item-text="DescripcionLarga"
                        label="Grupo ocupacional ALAB"
                        v-model="form.causas.grupo_ocupacional_alab"
                        hide-details="auto"
                        :error="form.errors.has('causas.grupo_ocupacional_alab')"
                        :error-messages="form.errors.get('causas.grupo_ocupacional_alab')"
                    ></v-select>
                </v-col>
                <!-- causas.tipo_agente_agan -->
                <v-col cols="12" sm="6" v-if="tipo_agente_agan_show">
                    <v-select dense
                        :items="meta.tipo_agente_agan_list"
                        item-value="IdTipoAgenteAGAN"
                        item-text="DescripcionLarga"
                        label="Tipo de agente ALAB"
                        v-model="form.causas.tipo_agente_agan"
                        hide-details="auto"
                        :error="form.errors.has('causas.tipo_agente_agan')"
                        :error-messages="form.errors.get('causas.tipo_agente_agan')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        causasExternasMorbilidad: { type: Array, default: () => [] },
        servicioTipoId: { type: undefined }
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

    methods: {
        clearCausasEM() {
            this.form.causas.lugar_evento = null
            this.form.causas.tipo_evento = null
            this.form.causas.seguridad = null
            this.form.causas.relacion_agresor_victima = null
            this.form.causas.clase_accidente = null
            this.form.causas.tipo_vehiculo = null
            this.form.causas.tipo_transporte = null
            this.form.causas.ubicacion_lesionado = null
            this.form.causas.posicion_lesionado_alab = null
            this.form.causas.grupo_ocupacional_alab = null
            this.form.causas.tipo_agente_agan = null
        },

        handleCausasEM() {
            if( this.servicioTipoId == this.sghEmergenciaConsultorios || this.servicioTipoId == this.sghEmergenciaObservacion){
            
                let causaEM = parseInt(this.form.causas.causa_externa_morbilidad)

                this.metaRequire = []

                this.clearCausasEM()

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
            }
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