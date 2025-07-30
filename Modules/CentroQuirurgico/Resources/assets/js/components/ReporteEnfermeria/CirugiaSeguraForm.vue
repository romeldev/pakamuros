<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-tabs fixed-tabs background-color="cqx" dark v-model="tab">
                            <v-tab>ENTRADA</v-tab>
                            <v-tab>PAUSA</v-tab>
                            <v-tab>SALIDA</v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab" class="pa-3">
                            <v-tab-item>
                                <CirugiaSeguraEntrada :item="item" :action="action" :key="`entrada-${item?.IdReporte || 'nuevo'}`"                                />
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraPausa :item="item" :action="action"   :key="`pausa-${item?.IdReporte || 'nuevo'}`"   />
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraSalida :item="item" :action="action"  :key="`salida-${item?.IdReporte || 'nuevo'}`"  @close="close" />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
   
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CirugiaSeguraEntrada from './CirugiaSeguraEntrada.vue';
import CirugiaSeguraPausa from './CirugiaSeguraPausa.vue';
import CirugiaSeguraSalida from './CirugiaSeguraSalida.vue';
import { mapState } from 'vuex';

export default {
    components: {
        CirugiaSeguraEntrada,
        CirugiaSeguraPausa,
        CirugiaSeguraSalida,
    },
    data() {
        return {
            title: 'LISTA DE VERIFICACIÓN DE CIRUGÍA SEGURA',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/reportes-chequeos-pre-sop',
            item: {},  
            tab: 0,
        };
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        ...mapState({
            programacion: state => state.cqx.atencion.programacion
        }),
    },

    methods: {
        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
        },

        async open({ action, item, index }) {
            this.dialog = true;
            this.action = action;
            if (action === 'edit') {
               // console.log('cirugiaitem',item)
                // this.form.IdReporte=item.IdReporte
                this.item = item; // enviar todo el objeto al hijo

            } else {
          

                
            }
        },

 
  
 
    }
};
</script>
