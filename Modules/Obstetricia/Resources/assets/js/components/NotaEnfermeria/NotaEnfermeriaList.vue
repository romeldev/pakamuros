<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <template v-if="controlestadoabierto === 0">
                <v-btn rounded class="ml-3" x-small color="primary" @click="clickCrud('create')"
                    v-if="!readMode && !tieneAlta" :disabled="!itemsLoaded">
                    <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
                </v-btn>
            </template>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table :headers="headers" dense :items="items" density="compact" item-key="name" disable-filtering
                disable-sort :loading="loading">
                <template v-slot:[`item.FechaApertura`]="{ item }">

                    {{ formatFecha(item.FechaApertura) }}
                </template>
                <template v-slot:[`item.FechaCierre`]="{ item }">

                    {{ formatFecha(item.FechaCierre) }}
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
                                <v-list-item @click="generaVistaPrevia(item)">
                                    <v-list-item-title class="primary--text">
                                        <v-icon small class="primary--text" left>mdi-file-eye</v-icon>
                                        Vista Previa
                                    </v-list-item-title>
                                </v-list-item>

                                <!-- <v-list-item @click="clickCrud('edit', item, index)" v-if="!readMode"
                                    :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)">
                                    <v-list-item-title class="success--text">
                                        <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                    </v-list-item-title>
                                </v-list-item> -->
                                <v-list-item @click="clickCrud('edit', item, index)">
                                    <v-list-item-title class="success--text">
                                        <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                    </v-list-item-title>
                                </v-list-item>


                                <v-list-item @click="clickCrud('delete', item, index)" v-if="!readMode"
                                    :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)">
                                    <v-list-item-title class="error--text">
                                        <v-icon small class="error--text" left>mdi-delete</v-icon>
                                        Eliminar
                                    </v-list-item-title>
                                </v-list-item>

                            </template>
                            <template v-else>
                                <v-list-item @click="clickCrud('show', item, index)">
                                    <v-list-item-title>
                                        <v-icon small left>mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title>
                                </v-list-item>
                                <!-- <v-list-item @click="generaReporte(item)">
                                    <v-list-item-title class="primary--text">
                                        <v-icon small class="primary--text" left>mdi-printer-check</v-icon>
                                        Imprimir
                                    </v-list-item-title>
                                </v-list-item> -->
                                <v-list-item @click="goReport(item)">
                                    <v-list-item-title class="primary--text">
                                        <v-icon small class="primary--text" left>mdi-printer-check</v-icon>
                                        Imprimir
                                    </v-list-item-title>
                                </v-list-item>

                                <v-list-item v-if="controlestadoabierto === 0 && !readMode" @click="reabrirItem(item)"
                                    :disabled="String(item.IdResponsable) !== String($user().IdEmpleado)">
                                    <v-list-item-title class="cyan--text">
                                        <v-icon small class="cyan--text" left>mdi-reload</v-icon>
                                        Reabrir
                                    </v-list-item-title>
                                </v-list-item>
                            </template>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>
<script>
import moment from "moment";

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
    },

    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'NOTAS DE OBSTETRICIA',
            loading: false,
            apiResource: `/obstetricia/notas-enfermeria`,
            controlestadoabierto: null,
            controlestadocerrado: null,
            headers: [
                { text: 'ID', value: 'IdNota', align: 'center' },
                { text: 'Fecha Apertura', value: 'FechaApertura', align: 'center' },
                { text: 'Responsable', value: 'IdResponsablee' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Fecha Cierre', value: 'FechaCierre', align: 'center' },
                { text: 'Servicio', value: 'NombreServicio', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },

            ],
            items: [],
            itemsLoaded: false,
            form: new Form({
            })
        }
    },

    mounted() {
        this.getData()
        console.log('66666--->')
    },
    computed: {


        tieneAlta() {
            return this.Atencion.TieneAlta
        }
    },
    methods: {
        // formatFecha(fecha) {
        //     console.log("hola fecha");
        //     return moment(fecha).format('DD/MM/YYYY HH:mm');
        // },
        clickCrud(action = 'create', item = null, index = null) {
            if (action == 'create') {

                item = [...this.items].filter(ne => ne.IdAtencion == this.IdAtencion).sort((a, b) => b.IdNota - a.IdNota)[0] || {
                    IdAtencion: this.IdAtencion,
                    IdServicio: this.ServicioIngreso
                }
                // item = {
                //     IdAtencion: this.IdAtencion,
                //     Sato2: this.IdAtencion,
                //     Talla: this.IdAtencion,
                // }
            }

            const ingreso = {
                IdTipoEdad: this.Atencion.IdTipoEdad,
                Edad: this.Atencion.Edad,
                IdTipoSexo: this.Atencion.Paciente.IdTipoSexo
            }

            this.$emit('click:crud', { action, item, index, ingreso })
        },
        async reabrirItem(item) {
            const response = await axios.post('/obstetricia/actualizar_notasdatossubjetivos_null/' + item.IdNota, {
                campo: 'Estado',
                DatosObjetivos: '0',
            });

            console.log('Respuesta del servidor:', response);
            await this.getData();
            // Actualizar el contador de estados
            this.controlestadoabierto++;
            this.controlestadocerrado--;
            if (this.controlestadocerrado === 0) {
                this.mostrarBotonCrear = false;
            }
            this.$emit('itemReabierto', item);
            console.log('Evento recibido:', item);
        },

        formatFecha(fecha) {
            if (!fecha) {
                return '';
            }
            console.log("hola fecha");
            return moment(fecha).format('DD/MM/YYYY HH:mm');
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion

                }
                // console.log('IdAtencion:', this.IdAtencion);
                // console.log('IdEmerHosp:', this.Atencion.EmerHosp?.Atencion.IdAtencion);
                const { data } = await this.form.get(this.apiResource, { params })
                this.items = data.data
                this.itemsLoaded = true
                let countAbierto = 0;
                let countCerrado = 0;
                this.items.forEach(item => {
                    if (item.Estado.toLowerCase() === "abierto") {
                        countAbierto++;
                    } else if (item.Estado.toLowerCase() === "cerrado") {
                        countCerrado++;
                    }
                });
                this.controlestadoabierto = countAbierto
                this.controlestadocerrado = countCerrado
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud', { action, item, index })
        },
        // generaReporte(item) {
        //     console.log('pdf-->', item)
        //     window.open(`/obstetricia/nota/pdf/${item.IdNota}`);
        // },
        goReport(item) {
            if (!item || !item.IdNota) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdNota}/report`;
            window.open(url, '_blank');
        },

        generaVistaPrevia(item) {
            if (!item || !item.IdNota) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdNota}/reportprevia`;
            window.open(url, '_blank');
        },
        updateItem({ action, item, index }) {
            if (action == 'create') {
                //this.items.unshift(item)
                this.getData()
            } else if (action == 'delete') {
                // const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                // this.items.splice(foundIndex, 1)
                this.getData()
            } else if (action == 'cerrarnota') {
                this.getData()
            } else if (action == 'edit') {
                // const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                // this.items.splice(foundIndex, 1, item)
                this.getData()
            }
        },

    }
}
</script>
<style></style>
