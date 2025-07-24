<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left @click="onReport">{{ icon }}</v-icon>
            <label class="pt-1" @click="onReport">
                <span class="font-weight-bold">{{ title }}</span>
                
                <span
                    v-if="_hasIdFua"
                    class="text-caption"
                >({{ Fua.NroFormato }})</span>
                
                <v-chip
                    class="ml-3 text-white text-uppercase"
                    x-small
                    v-if="_hasIdFua"
                    :color="Fua.Estado.Color"
                >{{ Fua.Estado.Descripcion }}</v-chip>
            </label>

            <v-spacer></v-spacer>

            <v-btn x-small fab
                elevation="0"
                title="Generar"
                @click="onGenerate"
                color="blue"
                v-if="!_hasIdFua && _hasRefCon && EsAutor"
                class="heartbeat"
            >
                <v-icon small class="text-white">mdi-auto-fix</v-icon>
            </v-btn>


            <v-menu offset-y>
                <template v-slot:activator="{ on, attrs }">
                    <v-btn
                        color="grey darken-1"
                        dark
                        v-bind="attrs"
                        v-on="on"
                        icon
                        small
                        class="ml-3"
                        v-show="_hasIdFua"
                    >
                        <v-icon>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <v-list dense class="py-0">
                    <v-list-item @click="onReport" v-if="_hasIdFua">
                        <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-file</v-icon>
                                            Reporte
                                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="onEdit" v-if="_hasIdFua && !_isSent && _fuaAbierto && EsAutor">
                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-card-subtitle>

        <!-- <v-card-text>
            <pre>{{ Fua }}</pre>
        </v-card-text> -->
     
        <FuaForm
            ref="FuaForm"
            @submited="handleFuaForm"
        />

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </v-card>
</template>
<script>
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'

export default {

    props: {
        IdCuenta: { type: Number, default: null },
        IdAtencion: { type: Number, default: null },
        Fua: { type: Object, default: {} },
        CodigoDestino: { type: String, default: null },
        IdContrareferencia: { type: Number, default: null },
        IdReferencia: { type: Number, default: null },
        EsAutor: { type: Boolean, default: false },
    },

    components: {
        FuaForm,
    },

    data() {
        return {
            icon: 'mdi-format-line-style',
            title: 'FUA',
            sending: false,
            signing: false,
        }
    },

    computed: {
        _hasIdFua() {
            return !!this.Fua.IdFua
        },

        _isSent() {
            return this.Fua.IsSent===true
        },

        _isSigned() {
            return this.Fua.IsSigned===true
        },

        _hasRefCon() {
            if(this.CodigoDestino==='C' && this.IdContrareferencia !== null) {
                return true
            }

            if(this.CodigoDestino==='R') {
                // TODO: generar referencia no soportado aun
                return true
            }

            if(!['C', 'R'].includes(this.CodigoDestino)) {
                return true
            }
        },

        _fuaAbierto() {
            return this.Fua.Estado.IdEstado === 1
        },
    },
    
    methods: {
        open() {
            this.onGenerate()
        },

        onGenerate() {
            this.$refs.FuaForm.open({ action: 'create', item: { IdAtenciones: [this.IdAtencion]}})
        },

        onEdit() {
            this.$refs.FuaForm.open({ action: 'edit', item: { IdFua: this.Fua.IdFua } })
        },

        onReport() {
            window.open(`/sis/fuas/${this.Fua.IdFua}/pdf`, '_blank')
        },

        handleFuaForm({ action, item }) {
            if(action === 'create' || action === 'edit') {
                const data = {
                    IdFua: item.IdFua,
                    NroFormato: item.NroFormato,
                    IsSent: item.Estado.IdEstado === 4,
                    IsSigned: false,
                    Estado: {
                        IdEstado: item.Estado.IdEstado,
                        Descripcion: item.Estado.Descripcion,
                        Color: item.Estado.Color,
                    },
                }
                this.$store.commit('externa/atencion/SET_FUA', data)
                this.$emit('submited', {action, item})
            }else if(action === 'delete') {
                this.$store.commit('externa/atencion/SET_FUA', {})
            }
        },

        handleSignatureOk() {
            // not implemented
        },
    }
}
</script>

<style>

</style>