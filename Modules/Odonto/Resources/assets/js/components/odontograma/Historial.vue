<template>
    <v-dialog v-model="dialog" scrollable persistent :width="dialogWith" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <template v-if="this.tab == 'tab-1'">
                    <v-icon left>mdi-history</v-icon>
                    HISTORIAL DE EVALUACIONES
                </template>
                <template v-else>
                    <v-icon left>mdi-tooth-outline</v-icon>
                    RESUMEN DE CONDICIÓN DENTAL
                </template>
                <v-spacer></v-spacer>
                <v-btn x-small @click="close()" color="error" title="Cerrar" fab dark>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <spinner v-if="busy" />
                <template v-else>
                    <v-tabs-items v-model="tab">
                        <v-tab-item value="tab-1">
                            <v-list rounded dense>
                                <!-- <v-subheader> <v-icon>mdi-history</v-icon><strong>HISTORIAL DE
                                        EVALUACIONES</strong></v-subheader> -->
                                <v-list-item-group color="primary">
                                    <v-list-item v-for="(item, i) in items" :key="i" @click="clickItem(item)" style="background-color: #d2ecff;">
                                        <v-list-item-icon>
                                            <v-icon>mdi-cursor-pointer</v-icon>
                                        </v-list-item-icon>
                                        <v-list-item-content>
                                            <v-list-item-title>
                                                <strong>FECHA:</strong> {{ item.Fecha }} -
                                                <strong>CUENTA </strong> ({{ item.CuentaId }})
                                            </v-list-item-title>
                                        </v-list-item-content>
                                    </v-list-item>
                                </v-list-item-group>
                            </v-list>
                        </v-tab-item>
                        <v-tab-item value="tab-2">
                            <v-card class="elevation-0 mt-n4">
                                <v-card-text>
                                    <v-row dense no-gutters align="center">
                                        <v-col cols="12" md="8">
                                            <Odontograma readonly :dientesIni="dientes" />
                                        </v-col>
                                        <v-col cols="12" md="4" align="center">
                                            <strong>RESUMEN DE CONDICIÓN DENTAL</strong>
                                            <div class="resumen-scroll">
                                                <ResumenCondiciones :dientes="dientes" />
                                            </div>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                                <v-card-actions>
                                    <v-btn small @click="back()" :loading="busy" dark color="error">
                                        <v-icon left>
                                            mdi-arrow-left-bold-box-outline
                                        </v-icon>
                                        Atrás
                                    </v-btn>
                                    <v-spacer></v-spacer>
                                    <v-btn small @click="addEvaluacion()" color="primary" :disabled="readonly">
                                        <v-icon>mdi-content-save-edit-outline</v-icon>
                                        CARGAR EVALUACIÓN AL FORMULARIO Y EDITAR
                                    </v-btn>
                                </v-card-actions>
                            </v-card>
                        </v-tab-item>
                    </v-tabs-items>
                </template>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Odontograma from './Odontograma.vue';
import ResumenCondiciones from './ResumenCondiciones.vue';
import { processDientesRaw } from '@moduleOdonto/plugins/helpers'
export default {
    props: {
        readonly: { type: Boolean, default: false },
    },
    components: { Odontograma, ResumenCondiciones },
    data: () => ({
        tab: 'tab-1',
        dialog: false,
        busy: false,
        data: null,
        items: [],
        dientes: [],
    }),
    computed: {
        dialogWith() {
            return this.tab == 'tab-2' ? '90rem' : '35rem';
        }
    },
    methods: {
        async open(IdPaciente) {
            this.dialog = true;
            this.getHistorico(IdPaciente);
        },
        async getHistorico(IdPaciente) {
            try {
                this.busy = true;
                let params = { service: 'historico', IdPaciente: IdPaciente };
                const { data } = await axios.get(`/odonto`, { params: params });
                this.items = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false;
            }
        },
        async geEvaluacion(id) {
            try {
                this.busy = true;
                const { data } = await axios.get(`/odonto/evaluacion/${id}`);
                this.data = data;
                let dientesIni = data.DientesIni;
                dientesIni = processDientesRaw(dientesIni);
                this.dientes = dientesIni;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false;
            }
        },
        async clickItem(item) {
            this.tab = 'tab-2';
            await this.geEvaluacion(item.id);
        },
        back() {
            this.tab = 'tab-1';
            this.data = null;
            this.dientes = [];
        },
        close() {
            this.tab = 'tab-1';
            this.data = null;
            this.items = [];
            this.dientes = [];
            this.dialog = false;
        },
        addEvaluacion() {
            if (!this.data) return;
            this.$emit('handleItem', this.data);
            this.close();
        }
    },
}
</script>

<style scoped>
.resumen-scroll {
    height: calc(50vh);
    overflow-y: auto;
}
</style>
