<template>
    <div>
        <v-btn icon small @click="open()" title="Historial">
            <v-icon color="#f0f8ff" left>mdi mdi-file-table</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog
            v-model="dialog"
            scrollable width="900"
            persistent
            :fullscreen="$vuetify.breakpoint.smAndDown"
        >
            <v-card outlined>
                <v-card-title>
                    <v-icon left>{{icon}}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="pa-0">
                    <v-data-table class="data-table" dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        :loading="loading"
                        :height="$vuetify.breakpoint.smAndDown? null: '500px'"
                        :fixed-header="!$vuetify.breakpoint.smAndDown"
                        mobile-breakpoint="0"
                    >
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                            {{ item.FechaHoraIngreso | moment("DD/MM/YYYY HH:mm") }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon v-if="item.IdTipoServicio == ce" small @click=" printHistoria(item.IdAtencion)" color="red lighten-1">
                                <v-icon>mdi-file-pdf-box</v-icon>
                            </v-btn>
                            <v-btn icon v-if="emerHospi.includes(item.IdTipoServicio)" small @click="printEpicrisis(item.IdAtencion) " color="red lighten-1">
                                <v-icon>mdi-file-pdf-box</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>

export default {
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'HISTORIAL DE ATENCIONES',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'FECHA', value: 'FechaHoraIngreso' },
                { text: 'MÉDICO', value: 'MedicoIngreso' },
                { text: 'SERVICIO', value: 'ServicioIngreso' },
                /*{ text: 'EDAD', value: 'Edad' },
                { text: 'PRESION', value: 'Triaje.Presion' },
                { text: 'TALLA', value: 'Triaje.Talla' },
                { text: 'TEMP', value: 'Triaje.Temp' },
                { text: 'PESO', value: 'Triaje.Peso' },
                { text: 'PULSO', value: 'Triaje.Pulso' },
                { text: 'FR', value: 'Triaje.Fr' },
                { text: 'FC', value: 'Triaje.Fc' },
                { text: 'OBS', value: 'Observacion' },*/
            ],

            emerHospi: [2,3],
            ce: 1,
            items: [],
            loadedData: false,


        }
    },

    methods: {

        open() {
            this.dialog = true
            if(!this.loadedData)this.getData()
        },

        close() {
            this.dialog = false
        },
        
        async getData() {
            try {
                this.loading = true
                const {data} = await axios.get(`${this,this.apiResource}/${this.IdAtencion}/historial`)
                this.items = data.data
                this.loadedData = true
                
                //await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
            }
        },

        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        printEpicrisis(IdAtencion) {
            const url = `/emergencia/atenciones/${IdAtencion}/epicrisis`
            window.open(url,'_blank');
        },
    }
}
</script>

<style scoped>
.data-table >>> thead th {
    background: #124A71 !important;
}
</style>
