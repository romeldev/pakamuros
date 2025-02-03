<template>
    <v-dialog v-model="dialog" width="60rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="form.busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-skeleton-loader v-if="form.busy" type="list-item-three-line" :loading="form.busy" />
                <v-timeline v-else align-top dense>
                    <v-timeline-item v-for="(evolucion, key) in items" v-if="evolucion.Recetas.length > 0" :key="key"
                        small
                        :color="registro.IdEvolucion === evolucion.IdEvolucion ? 'purple lighten-3' : 'teal lighten-3'">
                        <v-expansion-panels>
                            <v-expansion-panel>
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <strong>{{ evolucion.Fecha }}</strong>
                                        </v-col>
                                        <v-col cols="12" sm="9">
                                            <strong>N°({{ evolucion.IdEvolucion }})</strong>
                                            {{ evolucion.Medico }}
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content>
                                    <v-expansion-panels>
                                        <v-expansion-panel v-for="receta, in evolucion.Recetas" :key="receta.IdReceta">
                                            <v-expansion-panel-header>
                                                <strong><em>RECETA N° {{ receta.IdReceta }} - {{ receta.PuntoCarga }}</em></strong>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <table class="table table-sm" style="font-size: .78rem" width="100%">
                                                    <tbody>
                                                        <tr class="text-center" style="background-color: #f1f1f1">
                                                            <th>NOMBRE</th>
                                                            <th>DX</th>
                                                            <th>CANT</th>
                                                            <th>OBSERVACIONES</th>
                                                        </tr>
                                                        <tr v-for="(det, i) in receta.Detalles"
                                                            style="font-size: .83rem" @click="clickItem(det)" :key="i"
                                                            id="item">
                                                            <td>{{ det.Nombre }}</td>
                                                            <td class="text-center">{{ det.DxCIE10 }}</td>
                                                            <td class="text-center">{{ det.Cantidad }}</td>
                                                            <td class="text-center">{{ det.Observaciones }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </v-expansion-panel-content>
                            </v-expansion-panel>
                        </v-expansion-panels>
                    </v-timeline-item>
                </v-timeline>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from "vuex";
export default {
    data: () => ({
        icon: 'mdi-table',
        title: 'SOLICITUDES DE EXAMENES',
        dialog: false,
        items: new Array(),
        form: new Form({
            IdAtencion: null,
        }),
    }),
    computed: {
        ...mapState({
            registro: state => state.enfermeria.kardex.form || {}
        }),
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.items = new Array();
        },
        async open(idAtencion) {
            this.dialog = true;
            this.form.IdAtencion = idAtencion;
            this.fetchMeta();
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async fetchMeta() {
            try {
                this.form.busy = true;
                let { data } = await this.$fetchCommon('/enfermeria/common', 'getMetaKardexRecetasSrv', this.form.data());
                this.items = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        clickItem(row) {
            this.$emit('click:item', row);
            this.close();
        },
    },
}
</script>

<style scoped>
tr:hover#item {
    cursor: pointer;
    background-color: #fdf7ec;
}
</style>
