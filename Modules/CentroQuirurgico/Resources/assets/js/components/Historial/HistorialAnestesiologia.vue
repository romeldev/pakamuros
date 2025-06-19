<template>

        <v-card outlined >
            <v-card-subtitle class="d-flex py-2">
               <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
                <template>
                    <!-- <v-btn small icon color="primary" class="ml-1" @click="open()"
                        v-if="$canItem('Contrareferencias', 'Agregar')">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn> -->
                </template>
                <v-spacer></v-spacer>
            </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
            <v-card-text class="pa-0">
                <v-row v-if="items.length > 0">
                    <v-col cols="12">
                        <v-data-table class="data-table elevation-2 rounded" dense :headers="headers" :items="items"
                            disable-sort disable-filtering :loading="loading">
                            <template v-slot:[`item.FechaApertura`]="{ item }">
                                {{ item.FechaApertura | moment("DD/MM/YYYY HH:mm") }}
                            </template>
                            <template v-slot:[`item.actions`]="{ item, index }">
                                     <v-menu offset-y>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn icon small v-bind="attrs" v-on="on">
                                    <v-icon small>mdi-cog</v-icon>
                                </v-btn>
                            </template>
                            <v-list dense>
                                <template v-if="item.Estado === 'Abierto'">
                                <v-list-item @click="clickCrud('show', item, index)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>
                           
                                <v-list-item @click="goReport(item)">
                                    <v-list-item-icon>
                                        <v-icon>mdi-printer</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Reporte</v-list-item-title>
                                </v-list-item>
                              
                            </template>
                                <!-- <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteCirujano">Documento</v-btn> -->
                              
                            </v-list>
                        </v-menu>
                                <!-- <v-btn icon small @click="goReport(item)" color="red lighten-1">
                                    <v-icon>mdi-file-pdf-box</v-icon>
                                </v-btn> -->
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
                <!-- <v-alert v-else type="error" class="mt-2">
                    No hay datos de historial disponibles.
                </v-alert> -->
            </v-card-text>
        </v-card>
        <!-- </v-dialog> -->
</template>
<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdProgramacion: {
            type: Number,
            required: true
        }
    },
    data() {
        return {
            icon: 'mdi-medical-bag',
            title: 'HISTORIAL DE REPORTES ANESTESIOLOGÍA',
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            dialog: false,
            headers: [
               
                { text: 'N° CUENTA', value: 'IdAtencion' },
                { text: 'ID PROGRAMACIÓN', value: 'IdProgramacion' },
                { text: 'P. DE LA SALUD', value: 'Cirujanos' },
                { text: 'FECHA REGISTRO', value: 'FechaApertura' },
                { text: 'FORMATO', value: 'actions', width: 60, align: 'center' },
            ],
       
            emerHospi: [2, 3],
            ce: 1,
            items: [],
            loadedData: false,
        }
    },
    mounted() {
        this.getData();
    },

    methods: {
        clickCrud(action = 'create', item = null, index = null) {
            //  console.log("item",item)
            this.$emit('click:crud', { action, item, index })
        },
        goReport(item) {
            if (!item || !item.IdReporteAnestesiologo) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporteAnestesiologo}/report`;
            window.open(url, '_blank');
        },
        open( item = null, index = null) {
            this.dialog = true
            if (!this.loadedData) this.getData()
             this.$emit('click:crud', { action, item, index })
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
               this.items = data.data.Anestesiologo || []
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
