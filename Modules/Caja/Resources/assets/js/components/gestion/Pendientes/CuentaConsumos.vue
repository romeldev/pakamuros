<template>
    <v-dialog v-model="showModal" persistent width="100%">
        <v-card v-if="!busy">
            <v-card-title>
                CONSUMO GENERAL DE CUENTA
                <v-btn elevation="0" x-small @click="close()" :disabled="busy" color="error" title="Cerrar" fab absolute
                    right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row dense>
                    <v-col cols="6">
                        <FiliacionIngreso :atencion="atencion" />
                    </v-col>
                    <v-col cols="6">
                        <FiliacionPaciente :paciente="atencion.Paciente || {}" />
                    </v-col>
                    <v-col cols="6">
                        <OrdenSrvList :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.OrdenesServicios || []" @handleItem="handleItem($event, 'OrdenSrv')" />
                    </v-col>
                    <v-col cols="6">
                        <RecetaSrvList :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.RecetasServ || []" @handleItem="handleItem($event, 'RecetaSrv')" />
                    </v-col>
                    <v-col cols="6">
                        <PreventaFarm :atencion="atencion" :IdServicio="atencion.IdServicio"
                            :IdMedico="atencion.IdMedico" :IdEvolucion="atencion.IdEvolucion"
                            :items="atencion.PreventasFarm || []" @handleItem="handleItem($event, 'PreventaFarm')" />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <v-skeleton-loader v-else v-bind="attrs" type="article, actions"></v-skeleton-loader>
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
