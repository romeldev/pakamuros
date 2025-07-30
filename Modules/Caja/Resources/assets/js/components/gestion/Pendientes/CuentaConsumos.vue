<template>
    <v-dialog v-model="showModal" persistent width="1260" :fullscreen="!$vuetify.breakpoint.lgAndUp">
        <v-card v-if="!busy">
            <v-card-title>
                <v-icon left>mdi-file-account</v-icon>
                CONSUMO GENERAL DE CUENTA
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()" :disabled="busy">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="12" md="6">
                        <FiliacionIngreso :atencion="atencion" />
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <FiliacionPaciente :paciente="atencion.Paciente || {}" />
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <OrdenSrvList :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.OrdenesServicios || []" @handleItem="handleItem($event, 'OrdenSrv')" />
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <RecetaSrvList :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.RecetasServ || []" @handleItem="handleItem($event, 'RecetaSrv')" />
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <PreventaFarm :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.PreventasFarm || []" @handleItem="handleItem($event, 'PreventaFarm')" />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <v-skeleton-loader v-else type="article, actions"></v-skeleton-loader>
    </v-dialog>
</template>

<script>
import FiliacionIngreso from './Atencion/Filiacion/FiliacionIngreso.vue';
import FiliacionPaciente from './Atencion/Filiacion/FiliacionPaciente.vue';
import PreventaFarm from './Atencion/Preventa/PreventaFarmList.vue';
import RecetaSrvList from './Atencion/Preventa/RecetaSrvList.vue';
import OrdenSrvList from './Atencion/Preventa/OrdenSrvList.vue';
export default {
    props: {
        cuenta: { type: String / Number },
    },
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        PreventaFarm,
        RecetaSrvList,
        OrdenSrvList
    },
    data: () => ({
        showModal: false,
        busy: false,
        atencion: new Object(),
    }),
    methods: {
        close() {
            this.showModal = false;
            this.atencion = new Object();
        },
        async open() {
            this.showModal = true;
            await this.find();
        },
        async find() {
            try {
                this.busy = true;
                let { data } = await axios.get(`/caja/common?service=consumoPorCuenta&cuenta=${this.cuenta}`)
                this.atencion = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.busy = false;
            }
        },
        handleItem(item, type) {
            this.$emit('handleItem', this.atencion, item, type);
            this.close();
        }
    },
}
</script>

<style></style>
