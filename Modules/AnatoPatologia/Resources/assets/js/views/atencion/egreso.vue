<template>
    <v-row>
        <!-- DestinoAtencion -->
        <v-col cols="12">
            <!-- {{ this.Atencion.Egreso.Observaciones }} -->
            <DestinoAtencion
                :readonly="this.readMode"
                :Atencion="atencion"
                :Egreso="egreso"
                @submited="handleDestinoAtencion"
            />

            <BtnContrareferencia
                class="mt-3"
                v-show="_tieneEgreso && _codigoDestino === 'C'"
                :IdCuenta="Atencion.IdCuenta"
                :Contrareferencia="contrareferencia"
                ref="BtnContrareferencia"
                @submited="handleContrareferenciaForm"
                :EsAutor="_esAutor"
            />

            <BtnFua
                class="mt-3"
                ref="BtnFua"
                v-show="_tieneEgreso && _esSis"
                :IdAtencion="atencion.IdAtencion"
                :IdCuenta="Atencion.IdCuenta"
                :Fua="fua"
                :CodigoDestino="_codigoDestino"
                :IdContrareferencia="contrareferencia.IdSolicitud"
                :IdReferencia="referencia.IdSolicitud"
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

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    components: {
        DestinoAtencion,
        Interconsultas,
        BtnContrareferencia,
        BtnFua,
        BtnHis,
    },

    data() {
        return {

        }
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
            atencion: (state) => state.anatopatologia.atencion.atencion,
            diagnosticos: (state) => state.anatopatologia.atencion.diagnosticos,
            interconsultas: (state) => state.anatopatologia.atencion.interconsultas,
            contrareferencia: (state) => state.anatopatologia.atencion.contrareferencia,
            referencia: (state) => state.anatopatologia.atencion.referencia || {},
            fua: (state) => state.anatopatologia.atencion.fua,
            his: (state) => state.anatopatologia.atencion.his,
            egreso: (state) => state.anatopatologia.atencion.atencion.Egreso,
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
        },

    }
}
</script>

<style>

</style>
