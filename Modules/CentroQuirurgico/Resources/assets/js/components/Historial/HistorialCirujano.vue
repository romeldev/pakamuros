<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="HISTORIAL DE REPORTE CIRUGIA">
            <v-icon size="32" color="#f0f8ff">mdi-knife</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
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
                            <v-data-table class="data-table elevation-2 rounded" dense :headers="headers" :items="items"
                                disable-sort disable-filtering :loading="loading">
                                <template v-slot:[`item.FechaApertura`]="{ item }">
                                    {{ item.FechaApertura | moment("DD/MM/YYYY HH:mm") }}
                                </template>
                                <template v-slot:[`item.actions`]="{ item }">
                                    <v-btn icon small @click="goReport(item)" color="red lighten-1">
                                        <v-icon>mdi-file-pdf-box</v-icon>
                                    </v-btn>
                                </template>
                                <template v-slot:[`item.Cirujanos`]="{ item }">
                                    <div v-if="Array.isArray(item.Cirujanos)">
                                        <div v-for="(cirujano, index) in item.Cirujanos" :key="index">
                                            {{ cirujano.ApellidosNombres }} <span v-if="cirujano.Rol">({{ cirujano.Rol
                                                }})</span>
                                        </div>
                                    </div>
                                    <div v-else>
                                        {{ item.Cirujanos?.ApellidosNombres || 'Sin datos' }}
                                    </div>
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
        IdProgramacion: {
            type: Number,
            required: false, // Cambiar a false
            default: null   // Añadir valor por defecto
        }
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'HISTORIAL DE REPORTE CIRUGIA',
            apiResource: '/cqx/reporte-cirujano',
            loading: false,
            dialog: false,
            headers: [
                { text: 'FORMATO', value: 'actions', width: 60, align: 'center' },
                { text: 'N° CUENTA', value: 'IdAtencion' },
                { text: 'ID PROGRAMACIÓN', value: 'IdProgramacion' },
                { text: 'P. DE LA SALUD', value: 'Cirujanos' },
                { text: 'FECHA REGISTRO', value: 'FechaApertura' },
            ],
            emerHospi: [2, 3],
            ce: 1,
            items: [],
            loadedData: false,
        }
    },

    methods: {
        goReport(item) {
            if (!item || !item.IdReporteAnestesiologo) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporteAnestesiologo}/report`;
            window.open(url, '_blank');
        },
        open() {
            this.dialog = true
            if (!this.loadedData) this.getData()
        },

        close() {
            this.dialog = false
        },
        async getData() {
            //  console.log("hola lista reporte")
            try {
                this.loading = true;
                console.log('Consultando API con IdProgramacion:', this.IdProgramacion);
                const { data } = await axios.get(this.apiResource, {
                    params: { IdProgramacion: this.IdProgramacion },
                });
                console.log('Respuesta completa del backend (data):', data);
                this.items = data.data.Cirujano || [];
            } catch (error) {
                console.error('Error cargando datos:', error);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },
        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        printEpicrisis(IdAtencion) {
            const url = `/emergencia/atenciones/${IdAtencion}/epicrisis`
            window.open(url, '_blank');
        },
    }
}
</script>

<style scoped>
.data-table>>>thead th {
    background: #124A71 !important;
}

.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 2px;
}
</style>
