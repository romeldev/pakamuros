<template>
    <v-row>
        <!-- Interconsultas -->
        <v-col cols="12" sm="12" md="6">
            <Interconsultas
                :readonly="!this.ateCeEditable"
                :IdAtencion="atencion.IdAtencion"
                :IdPaciente="atencion.IdPaciente"
                :IdServicio="atencion.IdServicioIngreso"
                :IdMedicoSolicitante="atencion.IdMedicoIngreso"
                :IdEspecialidadSolicitante="atencion.IdEspecialidadIngreso"
                :IdTipoServicio="1"
                :IdEvolucion="null"
                :items="interconsultas"
                :diagnosticos="diagnosticos"
            />
        </v-col>
        <!-- DestinoAtencion -->
        <v-col cols="12" sm="12" md="6">
            <DestinoAtencion
                :readonly="!this.ateCeEditable"
                :Atencion="atencion"
                :Egreso="egreso"
                @submited="handleDestinoAtencion"
            />

            <BtnContrareferencia
                class="mt-3"
                v-show="_tieneEgreso && _codigoDestino === 'C'"
                :IdCuenta="atencion.IdCuenta"
                :Contrareferencia="contrareferencia"
                ref="BtnContrareferencia"
                @submited="handleContrareferenciaForm"
                :EsAutor="_esAutor"
            />
            <BtnReferencia
                class="mt-3"
                v-show="_tieneEgreso && _idDestino === 84"
                :IdCuenta="atencion.IdCuenta"
                :Referencia="referencia"
                ref="BtnReferencia"
                @submited="handleReferenciaForm"
                :EsAutor="_esAutor"
            />

            <BtnFua
                class="mt-3"
                ref="BtnFua"
                v-show="_tieneEgreso && _esSis"
                :IdAtencion="atencion.IdAtencion"
                :IdCuenta="atencion.IdCuenta"
                :Fua="fua"
                :CodigoDestino="_codigoDestino"
                :IdContrareferencia="contrareferencia.IdSolicitud"
                :IdReferencia="referencia.IdSolicitud"
                :EsAutor="_esAutor"
                @submited="handleFuaForm"
            />

            <BtnHis
                class="mt-3"
                ref="BtnHis"
                v-show="_tieneEgreso && _generaHis"
                :IdAtencion="atencion.IdAtencion"
                :His="his"
                :EsAutor="_esAutor"
            />

            <BtnHistoriaCe
                class="mt-3"
                v-show="_tieneEgreso"
                :IdCuenta="atencion.IdCuenta"
                :IdAtencion="atencion.IdAtencion"
                :HistoriaCe="historiaCe"
                ref="BtnHistoriaCe"
                :EsAutor="_esAutor"
            />
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'

import DestinoAtencion from '../../components/Egreso/Destino.vue'
import Interconsultas from '@moduleCommon/components/Interconsulta2/Index.vue'
import BtnContrareferencia from '../../components/Egreso/BtnContrareferencia.vue'
import BtnReferencia from '../../components/Egreso/BtnReferencia.vue'
import BtnFua from '../../components/Egreso/BtnFua.vue'
import BtnHis from '../../components/Egreso/BtnHis.vue'
import BtnHistoriaCe from '../../components/Egreso/BtnHistoriaCe.vue'

export default {
    components: {
        DestinoAtencion,
        Interconsultas,
        BtnContrareferencia,
        BtnReferencia,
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
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            interconsultas: (state) => state.externa.atencion.interconsultas,
            contrareferencia: (state) => state.externa.atencion.contrareferencia,
            referencia: (state) => state.externa.atencion.referencia || {},
            fua: (state) => state.externa.atencion.fua,
            his: (state) => state.externa.atencion.his,
            egreso: (state) => state.externa.atencion.atencion.Egreso,
            historiaCe: (state) => state.externa.atencion.historiaCe,

            recetasFarm: (state) => state.externa.atencion.recetasFarm,
            recetasServ: (state) => state.externa.atencion.recetasServ,
            solicitudesProcedimientos: (state) => state.externa.atencion.solicitudesProcedimientos,
            ordenesTerapias: (state) => state.externa.atencion.ordenesTerapias,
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

        _idDestino() {
            return this.egreso.IdDestinoAtencion
        },

        _esAutor() {
            return this.atencion.IdMedicoIngreso == this.$user().IdMedico
        },

        _generaHis() {
            return this.atencion.HisProgramas === true
        }
    },

    methods: {
        handleDestinoAtencion({action}) {
            if(action === 'create') {
                if(this.registrarContrareferencia()) {
                    this.$refs.BtnContrareferencia.open()
                    return;
                }
                else if(this.registrarReferencia()) {
                    this.$refs.BtnReferencia.open()
                    //alert('Registrar referencia')
                    return;
                }
                else if(this.registrarFua()) {
                    this.$refs.BtnFua.open()
                    return;
                }
                else if(this.registrarHis()){
                    this.$refs.BtnHis.open()
                    return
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
                //&& this.egreso.DestinoAtencionCodigo === 'R'
                && this.egreso.IdDestinoAtencion == 84 // solo referencia consulta externa
                && this.referencia.IdSolicitud == null;
        },

        registrarFua() {
            return this._tieneEgreso === true
                && this._esSis === true
                && this._generaFuaEnBuzon === false
                && this.atencion.IdFua == null;
        },

        registrarHis() {
            return this._generaHis === true 
                && this._tieneEgreso === true
                && this.his.Id == null;
        },

        handleContrareferenciaForm({action, item}) {
            // console.warn('handleContrareferenciaForm', action, item);
            if(action==='create') {
                const vm = this
                const message = `La contrareferencia se registró correctamente!. ¿Desea enviarla al REFCON?`
                this.$store.dispatch('DIALOG_CONFIRM', {
                    title: 'Envío a Refcon',
                    message: message,
                    callback: () => {
                        vm.$refs.BtnContrareferencia.onSend()
                    },
                });
                /*setTimeout(() => {
                    if(confirm('¿La contrareferencia se registró correctamente!. ¿Desea enviarla al REFCON?')) {
                        vm.$refs.BtnContrareferencia.onSend()
                    }
                }, 1000)*/
            }
            else if(action==='send') {
                if(this.registrarFua()){
                    this.$refs.BtnFua.open()
                    return
                } 
                if(this.registrarHis()){
                    this.$refs.BtnHis.open()
                    return
                } 
            }
        },

        handleReferenciaForm({action, item}){
            if(action==='create') {
                const vm = this
                const message = `La referencia se registró correctamente!. ¿Desea enviarla al REFCON?`
                this.$store.dispatch('DIALOG_CONFIRM', {
                    title: 'Envío a Refcon',
                    message: message,
                    callback: () => {
                        vm.$refs.BtnReferencia.onSend()
                    },
                });
            }
            else if(action==='send') {
                if(this.registrarFua()){
                    this.$refs.BtnFua.open()
                    return
                } 
                if(this.registrarHis()){
                    this.$refs.BtnHis.open()
                    return
                } 
            }
        },

        handleFuaForm({action, item}){
            if(this.registrarHis()) this.$refs.BtnHis.open();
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
