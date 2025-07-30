<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <label class="pt-1">
                <span class="font-weight-bold">{{ title }}</span>
                
                <span
                    v-if="_hasIdHis"
                    class="text-caption"
                >({{ His.Id }})</span>
                
                <v-chip
                    class="ml-3 text-white text-uppercase"
                    x-small
                    v-if="_hasIdHis"
                    :color="His.Estado.Color"
                >{{ His.Estado.Descripcion }}</v-chip>
            </label>

            <v-spacer></v-spacer>

            <v-btn x-small fab
                elevation="0"
                title="Generar"
                @click="open('create')"
                color="blue"
                v-if="!_hasIdHis && EsAutor && !_isSigned"
                class="heartbeat"
            >
                <v-icon small class="text-white">mdi-auto-fix</v-icon>
            </v-btn>

            <v-icon color="firma"
                v-if="_isSigned"
                title="Hoja His firmada"
            >mdi-seal-variant</v-icon>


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
                        v-show="_hasIdHis"
                    >
                        <v-icon>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <v-list dense class="py-0">
                    <v-list-item @click="open('delete')" v-if="_hasIdHis && !_isSent && _hisAbierto && EsAutor && !_isSigned">
                        <v-list-item-title class="error--text">
                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                            Eliminar
                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="open('edit')" v-if="_hasIdHis && !_isSent && (_hisAbierto || _hisObservado) && EsAutor && !_isSigned">
                        <v-list-item-title class="success--text">
                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                            Editar
                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="open('show')" v-if="_hasIdHis && EsAutor">
                        <v-list-item-title>
                            <v-icon small left>mdi-eye</v-icon>
                            Ver
                        </v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-card-subtitle>

        <HisForm
            ref="HisForm"
            @submited="handleHisForm"
        />

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </v-card>
</template>
<script>
import HisForm from '@moduleHis/components/Auditoria/HisForm.vue'

export default {

    props: {
        IdAtencion: { type: Number, default: null },
        His: { type: Object, default: {} },
        EsAutor: { type: Boolean, default: false },
    },

    components: {
        HisForm,
    },

    data() {
        return {
            icon: 'mdi-alpha-h-circle',
            title: 'HIS',
            sending: false,
            signing: false,
        }
    },

    computed: {
        _hasIdHis() {
            return !!this.His.Id
        },

        _isSent() {
            return this.His.IsSent===true
        },

        _isSigned() {
            return this.His.Doc.IsSigned===true
        },

        _hisAbierto() {
            return this.His.Estado.Id === 1 
        },

        _hisObservado(){
            return this.His.Estado.Id === 4
        }
    },
    
    methods: {
        open(action = 'create') {
            if(action == 'create')
                this.$refs.HisForm.open({ action, item: { IdAtencion: this.IdAtencion}})
            else this.$refs.HisForm.open({ action, item: { Id: this.His.Id } })
        },

        onReport() {
            //window.open(`/sis/fuas/${this.Fua.IdFua}/pdf`, '_blank')
        },

        handleHisForm({ action, item }) {
            if(action === 'create' || action === 'edit') {
                const data = {
                    Id: item.Id,
                    IdCitaMinsa: item.IdCitaMinsa,
                    IsSent: item.Estado.Id === 4,
                    Estado: {
                        Id: item.Estado.Id,
                        Descripcion: item.Estado.Descripcion,
                        Color: item.Estado.Color,
                    },
                    Doc: item.Doc
                }
                this.$store.commit('externa/atencion/SET_HIS', data)
            }else if(action === 'delete') {
                const data = {
                    Id: null,
                    IdCitaMinsa: item.IdCitaMinsa,
                    IsSent: false,
                    Estado: {
                        Id: null,
                        Descripcion: null,
                        Color: null,
                    },
                    Doc: item.Doc
                }
                this.$store.commit('externa/atencion/SET_HIS', data)
                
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