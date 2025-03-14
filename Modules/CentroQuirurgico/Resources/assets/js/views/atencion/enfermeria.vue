<template>
    <v-row>
        <v-col cols="12">
            ENFERMERIA
        </v-col>

        <v-col cols="12" md="6">
            <v-card outlined>
                <v-card-title>
                    CHEQUEO PRE SOP
                    <v-spacer></v-spacer>
                    <!-- <v-btn class="cqx" @click="openChequeoPreSop()" v-if="!IdReporte">
                        GENERAR
                    </v-btn> -->
                    <v-btn class="cqx" @click="openChequeoPreSop('create')" v-if="!IdReporte">
                        GENERAR
                    </v-btn>
                    <v-btn-toggle v-else dense>
                        <v-btn @click="openChequeoPreSop('delete')">
                            <v-icon>mdi-delete-empty-outline</v-icon>
                        </v-btn>
                        <v-btn @click="openChequeoPreSop('edit')">
                            <v-icon>mdi-pencil</v-icon>
                        </v-btn>
                    </v-btn-toggle>
                </v-card-title>
                <v-card-text v-if="IdReporte">
                    <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%" height="500px"
                        frameborder="0"></iframe>
                </v-card-text>
                <ChequeoPreSop ref="ChequeoPreSop" />
            </v-card>
        </v-col>
        <v-col cols="12" md="6">
            <v-card outlined>
                <v-card-title>
                    CIRUGÍA SEGURA
                    <v-spacer></v-spacer>
                    <!-- <v-btn class="cqx" @click="openCirugiaSegura()" v-if="true">
                        GENERAR
                    </v-btn> -->
                    <v-btn class="cqx" @click="openCirugiaSegura('create')" v-if="!IdReporte">
                        GENERAR
                    </v-btn>
                    <v-btn-toggle v-else dense>
                        <v-btn @click="openCirugiaSegura('delete')">
                            <v-icon>mdi-delete-empty-outline</v-icon>
                        </v-btn>
                        <v-btn @click="openCirugiaSegura('edit')">
                            <v-icon>mdi-pencil</v-icon>
                        </v-btn>
                    </v-btn-toggle>
                </v-card-title>
                <v-card-text v-if="IdReporte">
                    <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%" height="500px"
                        frameborder="0"></iframe>
                </v-card-text>
                <CirugiaSegura ref="CirugiaSegura" />
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
import ChequeoPreSop from '../../components/ReporteEnfermeria/ChequeoPreSop.vue';
import CirugiaSegura from '../../components/ReporteEnfermeria/CirugiaSegura.vue';

import { mapState } from 'vuex';
export default {
    components: {
        ChequeoPreSop,
        CirugiaSegura,
    },

    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data || {},
            programacion: state => state.cqx.atencion.data?.Programacion || {},
        }),

        IdReporte() {
            return this.programacion.ReporteChequeoPreSop?.IdReporte  || null
        },
    },

    methods: {
        // openChequeoPreSop(action) {
        //     if(action == 'create') {
        //         this.$refs.ChequeoPreSop.open({action: 'create', id: null, atencion: this.atencion })
        //     }else {
        //         this.$refs.ChequeoPreSop.open({action: action, id: this.IdReporte, atencion: this.atencion })
        //     }
        // },
        openChequeoPreSop(action) {
            console.log("🔍 Método openChequeoPreSop llamado con:", action);
            console.log("📌 IdReporte:", this.IdReporte);
            console.log("📌 Atencion:", this.atencion);

            if (action === 'create') {
                this.$refs.ChequeoPreSop.open({ action: 'create', id: null, atencion: this.atencion });
            } else {
                this.$refs.ChequeoPreSop.open({ action: action, id: this.IdReporte, atencion: this.atencion });
            }
        },
  
        openCirugiaSegura(action) {
            console.log("🔍 Método openCirugia llamado con:", action);
            console.log("📌 IdReporte:", this.IdReporte);
            console.log("📌 Atencion:", this.atencion);
            if(action == 'create') {
                this.$refs.CirugiaSegura.open({action: 'create', id: null, atencion: this.atencion })
            }else {
                this.$refs.CirugiaSegura.open({action: action, id: this.IdReporte, atencion: this.atencion })
            }
        },
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.openChequeoPreSop()
        // })
    }
}
</script>

<style>

</style>