<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- causas.IdCausaExternaMorbilidad -->
                <v-col cols="12" sm="6">
                    <v-select dense clearable
                        :items="causasExternasMorbilidad"
                        item-value="IdCausaExternaMorbilidad"
                        item-text="DescripcionLarga"
                        label="Causa externa de morbilidad"
                        v-model="form.causas.IdCausaExternaMorbilidad"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdCausaExternaMorbilidad')"
                        :error-messages="form.errors.get('causas.IdCausaExternaMorbilidad')"
                        @change="handleCausasEM()"
                    ></v-select>
                </v-col>
                <!-- causas.IdLugarEvento -->
                <v-col cols="12" sm="6" v-if="lugar_evento_show">
                    <v-select dense
                        label="Lugar del evento"
                        :items="meta.lugar_evento_list"
                        item-value="IdLugarEvento"
                        item-text="DescripcionLarga"
                        v-model="form.causas.IdLugarEvento"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdLugarEvento')"
                        :error-messages="form.errors.get('causas.IdLugarEvento')"
                    ></v-select>
                </v-col>
                <!-- causas.IdTipoEvento -->
                <v-col cols="12" sm="6" v-if="tipo_evento_show">
                    <v-select dense
                        :items="meta.tipo_evento_list"
                        item-value="IdTipoEvento"
                        item-text="DescripcionLarga"
                        label="Tipo de evento"
                        v-model="form.causas.IdTipoEvento"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdTipoEvento')"
                        :error-messages="form.errors.get('causas.IdTipoEvento')"
                    ></v-select>
                </v-col>
                <!-- causas.IdSeguridad -->
                <v-col cols="12" sm="6" v-if="seguridad_show">
                    <v-select dense
                        :items="meta.seguridad_list"
                        item-value="IdSeguridad"
                        item-text="DescripcionLarga"
                        label="causas.IdSeguridad"
                        v-model="form.causas.IdSeguridad"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdSeguridad')"
                        :error-messages="form.errors.get('causas.IdSeguridad')"
                    ></v-select>
                </v-col>
                <!-- causas.IdRelacionAgresorVictima -->
                <v-col cols="12" sm="6" v-if="relacion_agresor_victima_show">
                    <v-select dense
                        :items="meta.relacion_agresor_victima_list"
                        item-value="IdRelacionAgresorVictima"
                        item-text="DescripcionLarga"
                        label="Relacion agresor victima"
                        v-model="form.causas.IdRelacionAgresorVictima"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdRelacionAgresorVictima')"
                        :error-messages="form.errors.get('causas.IdRelacionAgresorVictima')"
                    ></v-select>
                </v-col>
                <!-- causas.IdClaseAccidente -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.clase_accidente_list"
                        item-value="IdClaseAccidente"
                        item-text="DescripcionLarga"
                        label="Clase de accidente"
                        v-model="form.causas.IdClaseAccidente"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdClaseAccidente')"
                        :error-messages="form.errors.get('causas.IdClaseAccidente')"
                    ></v-select>
                </v-col>
                <!-- causas.IdTipoVehiculo -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.tipo_vehiculo_list"
                        item-value="IdTipoVehiculo"
                        item-text="DescripcionLarga"
                        label="Tipo de vehiculo"
                        v-model="form.causas.IdTipoVehiculo"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdTipoVehiculo')"
                        :error-messages="form.errors.get('causas.IdTipoVehiculo')"
                    ></v-select>
                </v-col>
                <!-- causas.IdTipoTransporte -->
                <v-col cols="12" sm="6" v-if="tipo_transporte_show">
                    <v-select dense
                        :items="meta.tipo_transporte_list"
                        item-value="IdTipoTransporte"
                        item-text="DescripcionLarga"
                        label="Tipo de transporte"
                        v-model="form.causas.IdTipoTransporte"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdTipoTransporte')"
                        :error-messages="form.errors.get('causas.IdTipoTransporte')"
                    ></v-select>
                </v-col>
                <!-- causas.IdUbicacionLesionado -->
                <v-col cols="12" sm="6" v-if="ubicacion_lesionado_show">
                    <v-select dense
                        :items="meta.ubicacion_lesionado_list"
                        item-value="IdUbicacionLesionado"
                        item-text="DescripcionLarga"
                        label="Ubicación del lesionado"
                        v-model="form.causas.IdUbicacionLesionado"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdUbicacionLesionado')"
                        :error-messages="form.errors.get('causas.IdUbicacionLesionado')"
                    ></v-select>
                </v-col>
                <!-- causas.IdPosicionLesionadoALAB -->
                <v-col cols="12" sm="6" v-if="posicion_lesionado_alab_show">
                    <v-select dense
                        :items="meta.posicion_lesionado_alab_list"
                        item-value="IdPosicionLesionadoALAB"
                        item-text="DescripcionLarga"
                        label="Posición del lesionado ALAB"
                        v-model="form.causas.IdPosicionLesionadoALAB"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdPosicionLesionadoALAB')"
                        :error-messages="form.errors.get('causas.IdPosicionLesionadoALAB')"
                    ></v-select>
                </v-col>
                <!-- causas.IdGrupoOcupacionalALAB -->
                <v-col cols="12" sm="6" v-if="grupo_ocupacional_alab_show">
                    <v-select dense
                        :items="meta.grupo_ocupacional_alab_list"
                        item-value="IdGrupoOcupacionalALAB"
                        item-text="DescripcionLarga"
                        label="Grupo ocupacional ALAB"
                        v-model="form.causas.IdGrupoOcupacionalALAB"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdGrupoOcupacionalALAB')"
                        :error-messages="form.errors.get('causas.IdGrupoOcupacionalALAB')"
                    ></v-select>
                </v-col>
                <!-- causas.IdTipoAgenteAGAN -->
                <v-col cols="12" sm="6" v-if="tipo_agente_agan_show">
                    <v-select dense
                        :items="meta.tipo_agente_agan_list"
                        item-value="IdTipoAgenteAGAN"
                        item-text="DescripcionLarga"
                        label="Tipo de agente ALAB"
                        v-model="form.causas.IdTipoAgenteAGAN"
                        hide-details="auto"
                        :error="form.errors.has('causas.IdTipoAgenteAGAN')"
                        :error-messages="form.errors.get('causas.IdTipoAgenteAGAN')"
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
            this.form.causas.IdLugarEvento = null
            this.form.causas.IdTipoEvento = null
            this.form.causas.IdSeguridad = null
            this.form.causas.IdRelacionAgresorVictima = null
            this.form.causas.IdClaseAccidente = null
            this.form.causas.IdTipoVehiculo = null
            this.form.causas.IdTipoTransporte = null
            this.form.causas.IdUbicacionLesionado = null
            this.form.causas.IdPosicionLesionadoALAB = null
            this.form.causas.IdGrupoOcupacionalALAB = null
            this.form.causas.IdTipoAgenteAGAN = null
        },

        handleCausasEM() {
            if( this.servicioTipoId == this.sghEmergenciaConsultorios || this.servicioTipoId == this.sghEmergenciaObservacion){
            
                let causaEM = parseInt(this.form.causas.IdCausaExternaMorbilidad)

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