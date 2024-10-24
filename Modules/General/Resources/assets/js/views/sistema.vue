<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row class="pa-3">
                <v-col cols="12" sm="12" md="6">
                    <General :data-form="form.General" @update="updateGeneral"/>
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Logos :data-form="form.Logos" @update="updateLogos"/>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <Reniec :data-form="form.Reniec" @update="updateReniec"/>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <ConsultaSis :data-form="form.ConsultaSis" @update="updateConsultaSis"/>
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Facturacion :data-form="form.Facturacion" @update="updateFacturacion"/>
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Soasis :data-form="form.Soasis" @update="updateSoasis"/>
                    <Refcon :data-form="form.Refcon" @update="updateRefcon" class="mt-3"/>
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Parametros />
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <PkCenter :data-form="form.PkCenter"  @update="updatePkCenter" />
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Arfsis :data-form="form.Arfsis"  @update="updateArfsis" />
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Arfsis :data-form="form.Arfsis"  @update="updateArfsis" />
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <Diabetes :data-form="form.Diabetes"  @update="updateDiabetes" />
                </v-col>
                <v-col cols="12" sm="12"  md="6">
                    <Migraciones :data-form="form.Migraciones"  @update="updateMigraciones" />
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <DevTools />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import General from '../components/Sistema/General.vue'
import Reniec from '../components/Sistema/Reniec.vue'
import ConsultaSis from '../components/Sistema/ConsultaSis.vue'
import Logos from '../components/Sistema/Logos.vue'
import Facturacion from '../components/Sistema/Facturacion.vue'
import Parametros from '../components/Sistema/Parametros.vue'
import Soasis from '../components/Sistema/Soasis.vue'
import Refcon from '../components/Sistema/Refcon.vue'
import PkCenter from '../components/Sistema/PkCenter.vue'
import Arfsis from '../components/Sistema/Arfsis.vue'
import Diabetes from '../components/Sistema/Diabetes.vue'
import SystemUpdate from '../components/Sistema/SystemUpdate.vue'
// import SystemUpdate from '../components/Sistema/SystemUpdate.vue'
import Migraciones from '../components/Sistema/Migraciones.vue'
import DevTools from '../components/Sistema/DevTools.vue'

export default {
    components: {
        General,
        Reniec,
        Logos,
        ConsultaSis,
        Facturacion,
        Parametros,
        Soasis,
        Refcon,
        PkCenter,
        Arfsis,
        Diabetes,
        SystemUpdate,
        // SystemUpdate,
        Migraciones,
        DevTools,
    },

    data() {
        return {
            icon: 'mdi-monitor',
            title: 'Sistema',
            form: new Form({
                General: {},
                Reniec: {},
                Logos: {},
                ConsultaSis: {},
                Facturacion: {},
                Soasis: {},
                Refcon: {},
                PkCenter: {},
                Arfsis: {},
                Diabetes: {},
                Migraciones: {},
            })
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        updatePkCenter(data) {
            this.form.PkCenter = data
        },

        updateGeneral(data) {
            this.form.General = data
        },

        updateReniec(data) {
            this.form.Reniec = data
        },

        updateLogos(data) {
            this.form.Logos = data
        },

        updateConsultaSis(data) {
            this.form.ConsultaSis = data
        },

        updateFacturacion(data) {
            this.form.Facturacion = data
        },

        updateSoasis(data) {
            this.form.Soasis = data
        },

        updateRefcon(data) {
            this.form.Refcon = data
        },

        updateDiabetes(data) {
            this.form.Diabetes = data
        },

        updateMigraciones(data){
            this.form.Migraciones = data
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await axios.get('/common/sistema')
                this.form.fill(data.data)
            } catch (error) {

            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
