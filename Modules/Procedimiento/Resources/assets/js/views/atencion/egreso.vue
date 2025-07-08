<template>
    <v-row>
        <!-- Interconsultas -->
        <v-col cols="12" sm="12" md="6">
            <!--Interconsultas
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
            /-->
        </v-col>
        <!-- DestinoAtencion -->
        <v-col cols="12" sm="12" md="6">
            <DestinoAtencion
                :readonly="!ateProcEditable"
                :Atencion="atencion"
                :Egreso="egreso"
                @submited="handleDestinoAtencion"
            />

            <BtnContrareferencia
                class="mt-3"
                v-show="_tieneEgreso && _codigoDestino === 'C' && _esConsultaExterna"
                :IdCuenta="atencion.IdCuenta"
                :Contrareferencia="contrareferencia"
                ref="BtnContrareferencia"
                @submited="handleContrareferenciaForm"
                :EsAutor="_esAutor"
            />

            <BtnReferencia
                class="mt-3"
                v-show="_tieneEgreso && _idDestino === 84 && _esConsultaExterna"
                :IdCuenta="atencion.IdCuenta"
                :Referencia="referencia"
                ref="BtnReferencia"
                @submited="handleReferenciaForm"
                :EsAutor="_esAutor"
            />

            <BtnFua
                class="mt-3"
                ref="BtnFua"
                v-show="_tieneEgreso && _esSis && _esConsultaExterna"
                :IdAtencion="atencion.IdAtencion"
                :IdCuenta="atencion.IdCuenta"
                :Fua="fua"
                :CodigoDestino="_codigoDestino"
                :IdContrareferencia="contrareferencia.IdSolicitud"
                :IdReferencia="referencia.IdSolicitud"
                :EsAutor="_esAutor"
            />

            <BtnHis
                class="mt-3"
                ref="BtnHis"
                v-show="_tieneEgreso && _esConsultaExterna"
                :IdAtencion="atencion.IdAtencion"
                :His="his"
                :EsAutor="_esAutor"
            />

            <BtnInformeProcedimiento
                class="mt-3"
                v-show="_tieneEgreso"
                :IdCuenta="atencion.IdCuenta"
                :IdOrden="orden.IdOrden"
                :InformeProcedimiento="docInformeProcedimiento"
                :EsAutor="_esAutor"
            />

        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'

import DestinoAtencion from '../../components/Egreso/Destino.vue'
import BtnInformeProcedimiento from '../../components/Egreso/BtnInformeProcedimiento.vue'
import BtnContrareferencia from '../../components/Egreso/BtnContrareferencia.vue'
import BtnFua from '../../components/Egreso/BtnFua.vue'
import BtnReferencia from '../../components/Egreso/BtnReferencia.vue'
import BtnHis from '../../components/Egreso/BtnHis.vue'

export default {
    components: {
        DestinoAtencion,
        BtnContrareferencia,
        BtnFua,
        BtnInformeProcedimiento,
        BtnReferencia,
        BtnHis,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
            atencion: (state) => state.procedimiento.orden.atencion,
            diagnosticos: (state) => state.procedimiento.orden.diagnosticos,
            contrareferencia: (state) => state.procedimiento.orden.contrareferencia,
            referencia: (state) => state.procedimiento.orden.referencia || {},
            fua: (state) => state.procedimiento.orden.fua,
            his: (state) => state.procedimiento.orden.his,
            egreso: (state) => state.procedimiento.orden.orden.Egreso,
            orden: (state) => state.procedimiento.orden.orden,
            docInformeProcedimiento: (state) => state.procedimiento.orden.docInformeProcedimiento,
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
            return this.orden.IdMedicoAtiende == this.$user().IdMedico
        },

        _esConsultaExterna() {
            return this.orden.IdTipoServicio == 1
        },

        _idDestino() {
            return this.egreso.IdDestinoAtencion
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
                && this.atencion.IdFua == null
                && this._esConsultaExterna;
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
            else if(action==='send' && this.registrarFua()) {
                this.$refs.BtnFua.open()
            }
        }

    }
}
</script>

<style>

</style>
