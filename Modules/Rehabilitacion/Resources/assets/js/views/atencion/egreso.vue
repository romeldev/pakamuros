<template>
    <v-row>
        <!-- DestinoAtencion -->
        <v-col cols="12" sm="12" md="12">
            <DestinoAtencion
                :readonly="!this.ateRehEditable"
                :Atencion="atencion"
                :Egreso="egreso"
                @submited="handleDestinoAtencion"
            />

            <!-- <BtnContrareferencia
                class="mt-3"
                v-show="_tieneEgreso && _codigoDestino === 'C'"
                :IdCuenta="atencion.IdCuenta"
                :Contrareferencia="contrareferencia"
                ref="BtnContrareferencia"
                @submited="handleContrareferenciaForm"
                :EsAutor="_esAutor"
            /> -->

            <BtnFua
                class="mt-3"
                ref="BtnFua"
                v-show="_tieneEgreso && _esSis"
                :IdAtencion="atencion.IdAtencion"
                :IdCuenta="atencion.IdCuenta"
                :Fua="fua"
                :CodigoDestino="_codigoDestino"
                :EsAutor="_esAutor"
            />

            <BtnHis
                class="mt-3"
                ref="BtnHis"
                v-show="_tieneEgreso"
                :IdAtencion="atencion.IdAtencion"
                :His="his"
                :EsAutor="_esAutor"
            />

            <!-- <BtnHistoriaCe
                class="mt-3"
                v-show="_tieneEgreso"
                :IdCuenta="atencion.IdCuenta"
                :IdAtencion="atencion.IdAtencion"
                :ReporteReh="reporteReh"
                ref="BtnHistoriaCe"
                :EsAutor="_esAutor"
            /> -->
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'

import DestinoAtencion from '../../components/Egreso/Destino.vue'
import Interconsultas from '@moduleCommon/components/Interconsulta2/Index.vue'
import BtnContrareferencia from '../../components/Egreso/BtnContrareferencia.vue'
import BtnFua from '../../components/Egreso/BtnFua.vue'
import BtnHis from '../../components/Egreso/BtnHis.vue'
import BtnHistoriaCe from '../../components/Egreso/BtnHistoriaCe.vue'

export default {
    components: {
        DestinoAtencion,
        Interconsultas,
        BtnContrareferencia,
        BtnFua,
        BtnHistoriaCe,
        BtnHis,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
            atencion: (state) => state.rehabilitacion.atencion.atencion,
            diagnosticos: (state) => state.rehabilitacion.atencion.diagnosticos,
            interconsultas: (state) => state.rehabilitacion.atencion.interconsultas,
            contrareferencia: (state) => state.rehabilitacion.atencion.contrareferencia,
            referencia: (state) => state.rehabilitacion.atencion.referencia || {},
            fua: (state) => state.rehabilitacion.atencion.fua,
            his: (state) => state.rehabilitacion.atencion.his,
            egreso: (state) => state.rehabilitacion.atencion.atencion.Egreso,
            reporteReh: (state) => state.rehabilitacion.atencion.reporteReh,

            recetasFarm: (state) => state.rehabilitacion.atencion.recetasFarm,
            recetasServ: (state) => state.rehabilitacion.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.rehabilitacion.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.rehabilitacion.atencion.ordenesTerapias,
        }),

        _esSis() {
            return this.atencion.IdFuenteFinanciamiento === 3
        },

        _generaFuaEnBuzon() {
            const servicio = this.servicios.find(x => x.IdServicio == this.atencion.IdServicioIngreso)
            return servicio?.GeneraFuaEnBuzon==true
        },

        _tieneEgreso() {
            return this.egreso.TieneEgreso === true
        },

        _codigoDestino() {
            return this.egreso.DestinoAtencionCodigo
        },

        _esAutor() {
            return this.atencion.IdMedicoIngreso == this.$user().IdMedico
        },
    },

    methods: {
        handleDestinoAtencion({action}) {
            if(action === 'create') {
                if(this.registrarContrareferencia()) {
                    this.$refs.BtnContrareferencia.open()
                    return;
                }
                // else if(this.registrarReferencia()) {
                //     alert('Registrar referencia')
                //     return;
                // }
                else if(this.registrarFua()) {
                    this.$refs.BtnFua.open()
                    return;
                }
            }
        },

        registrarContrareferencia() {
            return this._tieneEgreso === true
                && this.egreso.DestinoAtencionCodigo === 'C'
                && this.contrareferencia.IdSolicitud == null;
        },

        registrarReferencia() {
            return this._tieneEgreso === true
                && this.egreso.DestinoAtencionCodigo === 'R'
                && this.referencia.IdSolicitud == null;
        },

        registrarFua() {
            return this._tieneEgreso === true
                && this._esSis === true
                && this._generaFuaEnBuzon === false
                && this.atencion.IdFua == null;
        },

        handleContrareferenciaForm({action, item}) {
            // console.warn('handleContrareferenciaForm', action, item);
            if(action==='create') {
                const vm = this
                setTimeout(() => {
                    if(confirm('¿La contrareferencia se registró correctamente!. ¿Desea enviarla al REFCON?')) {
                        vm.$refs.BtnContrareferencia.onSend()
                    }
                }, 1000)
            }
            else if(action==='send' && this.registrarFua()) {
                this.$refs.BtnFua.open()
            }
        }


        // sugerirGenerarFua() {
        //     const servicioActual = this.servicios.find(x => x.IdServicio == this.Atencion.IdServicioIngreso)
        //     const esSis = this.Atencion.IdFuenteFinanciamiento == 3
        //     const generaFuaEnBuzon = servicioActual?.GeneraFuaEnBuzon==true

        //     if(esSis && !generaFuaEnBuzon) {
        //         if(this.Atencion.IdFua==null) {
        //             this.$refs.FuaForm.open({action: 'create', item: {IdAtenciones: [this.Atencion.IdAtencion]}})
        //         }else {
        //             this.$refs.FuaForm.open({action: 'edit', item: {IdFua: this.Atencion.IdFua}})
        //         }
        //     }
        // },
    }
}
</script>

<style>

</style>
