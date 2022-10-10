<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- IdCausaExternaMorbilidad -->
                <v-col cols="12" sm="6">
                    <v-select dense clearable
                        :items="causasEm"
                        item-value="IdCausaExternaMorbilidad"
                        item-text="Descripcion"
                        label="Causa externa de morbilidad"
                        v-model="form.IdCausaExternaMorbilidad"
                        hide-details="auto"
                        :error="form.errors.has('IdCausaExternaMorbilidad')"
                        :error-messages="form.errors.get('IdCausaExternaMorbilidad')"
                        @change="handleCausasEM()"
                    ></v-select>
                </v-col>
                <!-- IdLugarEvento -->
                <v-col cols="12" sm="6" v-if="lugar_evento_show">
                    <v-select dense
                        label="Lugar del evento"
                        :items="meta.lugar_evento_list"
                        item-value="IdLugarEvento"
                        item-text="DescripcionLarga"
                        v-model="form.IdLugarEvento"
                        hide-details="auto"
                        :error="form.errors.has('IdLugarEvento')"
                        :error-messages="form.errors.get('IdLugarEvento')"
                    ></v-select>
                </v-col>
                <!-- IdTipoEvento -->
                <v-col cols="12" sm="6" v-if="tipo_evento_show">
                    <v-select dense
                        :items="meta.tipo_evento_list"
                        item-value="IdTipoEvento"
                        item-text="DescripcionLarga"
                        label="Tipo de evento"
                        v-model="form.IdTipoEvento"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoEvento')"
                        :error-messages="form.errors.get('IdTipoEvento')"
                    ></v-select>
                </v-col>
                <!-- IdSeguridad -->
                <v-col cols="12" sm="6" v-if="seguridad_show">
                    <v-select dense
                        :items="meta.seguridad_list"
                        item-value="IdSeguridad"
                        item-text="DescripcionLarga"
                        label="IdSeguridad"
                        v-model="form.IdSeguridad"
                        hide-details="auto"
                        :error="form.errors.has('IdSeguridad')"
                        :error-messages="form.errors.get('IdSeguridad')"
                    ></v-select>
                </v-col>
                <!-- IdRelacionAgresorVictima -->
                <v-col cols="12" sm="6" v-if="relacion_agresor_victima_show">
                    <v-select dense
                        :items="meta.relacion_agresor_victima_list"
                        item-value="IdRelacionAgresorVictima"
                        item-text="DescripcionLarga"
                        label="Relacion agresor victima"
                        v-model="form.IdRelacionAgresorVictima"
                        hide-details="auto"
                        :error="form.errors.has('IdRelacionAgresorVictima')"
                        :error-messages="form.errors.get('IdRelacionAgresorVictima')"
                    ></v-select>
                </v-col>
                <!-- IdClaseAccidente -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.clase_accidente_list"
                        item-value="IdClaseAccidente"
                        item-text="DescripcionLarga"
                        label="Clase de accidente"
                        v-model="form.IdClaseAccidente"
                        hide-details="auto"
                        :error="form.errors.has('IdClaseAccidente')"
                        :error-messages="form.errors.get('IdClaseAccidente')"
                    ></v-select>
                </v-col>
                <!-- IdTipoVehiculo -->
                <v-col cols="12" sm="6" v-if="clase_accidente_show">
                    <v-select dense
                        :items="meta.tipo_vehiculo_list"
                        item-value="IdTipoVehiculo"
                        item-text="DescripcionLarga"
                        label="Tipo de vehiculo"
                        v-model="form.IdTipoVehiculo"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoVehiculo')"
                        :error-messages="form.errors.get('IdTipoVehiculo')"
                    ></v-select>
                </v-col>
                <!-- IdTipoTransporte -->
                <v-col cols="12" sm="6" v-if="tipo_transporte_show">
                    <v-select dense
                        :items="meta.tipo_transporte_list"
                        item-value="IdTipoTransporte"
                        item-text="DescripcionLarga"
                        label="Tipo de transporte"
                        v-model="form.IdTipoTransporte"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoTransporte')"
                        :error-messages="form.errors.get('IdTipoTransporte')"
                    ></v-select>
                </v-col>
                <!-- IdUbicacionLesionado -->
                <v-col cols="12" sm="6" v-if="ubicacion_lesionado_show">
                    <v-select dense
                        :items="meta.ubicacion_lesionado_list"
                        item-value="IdUbicacionLesionado"
                        item-text="DescripcionLarga"
                        label="Ubicación del lesionado"
                        v-model="form.IdUbicacionLesionado"
                        hide-details="auto"
                        :error="form.errors.has('IdUbicacionLesionado')"
                        :error-messages="form.errors.get('IdUbicacionLesionado')"
                    ></v-select>
                </v-col>
                <!-- IdPosicionLesionadoALAB -->
                <v-col cols="12" sm="6" v-if="posicion_lesionado_alab_show">
                    <v-select dense
                        :items="meta.posicion_lesionado_alab_list"
                        item-value="IdPosicionLesionadoALAB"
                        item-text="DescripcionLarga"
                        label="Posición del lesionado ALAB"
                        v-model="form.IdPosicionLesionadoALAB"
                        hide-details="auto"
                        :error="form.errors.has('IdPosicionLesionadoALAB')"
                        :error-messages="form.errors.get('IdPosicionLesionadoALAB')"
                    ></v-select>
                </v-col>
                <!-- IdGrupoOcupacionalALAB -->
                <v-col cols="12" sm="6" v-if="grupo_ocupacional_alab_show">
                    <v-select dense
                        :items="meta.grupo_ocupacional_alab_list"
                        item-value="IdGrupoOcupacionalALAB"
                        item-text="DescripcionLarga"
                        label="Grupo ocupacional ALAB"
                        v-model="form.IdGrupoOcupacionalALAB"
                        hide-details="auto"
                        :error="form.errors.has('IdGrupoOcupacionalALAB')"
                        :error-messages="form.errors.get('IdGrupoOcupacionalALAB')"
                    ></v-select>
                </v-col>
                <!-- IdTipoAgenteAGAN -->
                <v-col cols="12" sm="6" v-if="tipo_agente_agan_show">
                    <v-select dense
                        :items="meta.tipo_agente_agan_list"
                        item-value="IdTipoAgenteAGAN"
                        item-text="DescripcionLarga"
                        label="Tipo de agente ALAB"
                        v-model="form.IdTipoAgenteAGAN"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoAgenteAGAN')"
                        :error-messages="form.errors.get('IdTipoAgenteAGAN')"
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
        causasEm: { type: Array, default: () => [] },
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
            this.form.IdLugarEvento = null
            this.form.IdTipoEvento = null
            this.form.IdSeguridad = null
            this.form.IdRelacionAgresorVictima = null
            this.form.IdClaseAccidente = null
            this.form.IdTipoVehiculo = null
            this.form.IdTipoTransporte = null
            this.form.IdUbicacionLesionado = null
            this.form.IdPosicionLesionadoALAB = null
            this.form.IdGrupoOcupacionalALAB = null
            this.form.IdTipoAgenteAGAN = null
        },

        handleCausasEM() {
            // if( this.servicioTipoId == this.sghEmergenciaConsultorios || this.servicioTipoId == this.sghEmergenciaObservacion){
            
                let causaEM = parseInt(this.form.IdCausaExternaMorbilidad)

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
            // }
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