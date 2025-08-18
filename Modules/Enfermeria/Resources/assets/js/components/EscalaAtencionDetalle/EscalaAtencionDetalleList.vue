<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode && !tieneAlta"
                :disabled="!itemsLoaded"
            >
                <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
            </v-btn>
            <EscalaHistorial :IdAtencion="IdAtencion" :Atencion="Atencion" ref="EscalaHistorial"/>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-sort
                :loading="loading"
            >
                <template v-slot:[`item.nombreSubescala`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark :style="{ backgroundColor: detalle.ColorPuntaje || '#3fa1f8' }">{{ detalle.nombreSubescala }}</v-chip>
                        <v-chip x-small dark :style="{ backgroundColor: detalle.ColorPuntaje || '#3fa1f8' }">{{ detalle.Rango ? detalle.Rango : 'Sin rango' }}</v-chip>
                    </div>

                </template>

                <template v-slot:[`item.Puntaje`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        <v-chip x-small dark v-if="detalle.IdSubescala !== 13" :style="{ backgroundColor: detalle.ColorPuntaje || '#3fa1f8' }">{{ detalle.Puntaje}}</v-chip>

                        <v-chip small dark v-if="detalle.IdSubescala === 13" :style="{ backgroundColor: detalle.ColorPuntaje || '#3fa1f8' }">{{ romanos(detalle.Puntaje) }}</v-chip>
                    </div>
                </template>
                <!-- <template v-slot:[`item.Comentario`]="{ item }">
                    <div v-for="detalle in item.escalaDetalles" :key="detalle.IdEscalaAtencionDetalle">
                        {{ detalle.Comentario }}
                    </div>
                </template> -->
                <template v-slot:[`item.actions`]="{ item}" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item )" v-if="!readMode && !item.FechaCierre && esEditable(item) && !tieneAlta">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generatePdf(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Imprimir
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )" v-if="!readMode && !item.FechaCierre && esEditable(item) && !tieneAlta">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>

                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>

    </v-card>
</template>

<script>
import { success } from 'toastr';
import EscalaHistorial from './EscalaHistorial.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        EscalaHistorial
    },

    data() {
        return {
            icon: 'mdi-ruler',
            title: 'ESCALAS',
            loading: false,
            apiResource: `/enfermeria/escaladetalle`,

            headers: [
                { text: 'ID', value: 'IdEscalaAtencion', align: 'center' },
                // { text: 'ID Escala', value: 'IdEscala' },
                { text: 'Nombre General', value: 'nombreEscala' },
                { text: 'Escala', value: 'nombreSubescala', align: 'center' },
                { text: 'Puntaje', value: 'Puntaje', align: 'center', width: '80px' },
                // { text: 'Comentario', value: 'Comentario', align: 'center'},
                { text: 'Fecha Registro', value: 'FechaRegistro', align: 'center' },
                { text: 'Servicio', value: 'servicioIngreso', align: 'center' }, //Consultorio
                { text: 'Usuario', value: 'nombreUsuario' },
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
    },

    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud', {action, item})
        },
        romanos(num) {
            const romanNumerals = [
                    { value: 4, symbol: 'IV' },
                    { value: 3, symbol: 'III' },
                    { value: 2, symbol: 'II' },
                    { value: 1, symbol: 'I' },
                ];

                for (const { value, symbol } of romanNumerals) {
                if (num >= value) {
                    return symbol;
                }
            }
            return ''; // Si el número no está en el rango, devuelve una cadena vacía
        },

        esEditable(item) {
            if (!this.items || this.items.length === 0) {
                return false; // No hay registros disponibles
            }

            // Mapear los registros para obtener el IdEscalaAtencion más alto por cada IdSubescala
            let maxIdsPorSubescala = {};

            this.items.forEach((registro) => {
                registro.escalaDetalles.forEach((detalle) => {
                    const subescala = detalle.IdSubescala;
                    const escalaAtencion = registro.IdEscalaAtencion;

                    // Si no existe o encontramos un IdEscalaAtencion más alto, actualizamos
                    if (!maxIdsPorSubescala[subescala] || escalaAtencion > maxIdsPorSubescala[subescala]) {
                        maxIdsPorSubescala[subescala] = escalaAtencion;
                    }
                });
            });

            // Verificar si el item actual tiene el IdEscalaAtencion más alto para su IdSubescala
            return item.escalaDetalles.some(
                (detalle) => maxIdsPorSubescala[detalle.IdSubescala] === item.IdEscalaAtencion
            );
        },
        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    // itemsPerPage: this.itemsPerPage,
                    // page: this.page,
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                // const {data} = await this.form.get("/enfermeria/escaladetalle", {params})
                this.items = data.data
                this.itemsLoaded = true

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdEscalaAtencion==item.IdEscalaAtencion)
                // this.items.splice(index, 1, item)
                this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdEscalaAtencion==item)
                this.items.splice(index, 1)
            }else{
                //this.items.unshift(item)
                //this.items.push(item)
                this.getData()
            }
        },
        generatePdf(item) {
            const url = `/enfermeria/escaladetalle/${item.IdEscalaAtencion}/generar-pdf`;
            window.open(url, '_blank');
        },
    }
}
</script>

<style scoped>
</style>
