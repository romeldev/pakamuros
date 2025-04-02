<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="HISTORIAL DE ATENCIONES">
            <v-icon size="32" color="#f0f8ff">mdi-account-file-text</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog
            v-model="dialog"
            scrollable width="900"
            persistent
            :fullscreen="$vuetify.breakpoint.smAndDown"
        >
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>{{icon}}</v-icon>
                    <b>{{ title }}</b>
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row v-if="items.length > 0">
                        <v-col cols="12">
                            <v-data-table class="data-table elevation-2 rounded" dense
                                :headers="headers"
                                :items="items"
                                disable-sort
                                disable-filtering
                                :loading="loading"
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
                        </v-col>
                    </v-row>
                    <v-alert v-else type="error" class="mt-2">
                        No hay datos de historial disponibles.
                    </v-alert>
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
                { text: 'FORMATO', value: 'actions', width: 60, align: 'center' },
                { text: 'N° CUENTA', value: 'IdCuenta', width: 100, align: 'center' },
                { text: 'FECHA INGRESO', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'P. DE LA SALUD', value: 'MedicoIngreso' },
                { text: 'CONSULTORIO', value: 'ServicioIngreso' },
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
.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
     text-decoration-thickness: 2px;
     text-underline-offset: 2px;
}
</style>
